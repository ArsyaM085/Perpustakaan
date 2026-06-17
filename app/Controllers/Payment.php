<?php

namespace App\Controllers;

use App\Models\M_Anggota;
use App\Models\M_Buku;
use App\Models\M_Peminjaman;
use App\Models\M_Pengembalian;
use App\Models\M_Pembayaran;
use Config\Midtrans as MidtransConfig;

class Payment extends BaseController
{
    protected $midtransConfig;
    protected $modelPembayaran;
    protected $modelPeminjaman;
    protected $modelAnggota;

    public function __construct()
    {
        $this->midtransConfig  = new \Config\Midtrans();
        $this->modelPembayaran = new M_Pembayaran();
        $this->modelPeminjaman = new M_Peminjaman();
        $this->modelAnggota    = new M_Anggota();

        // Inisialisasi Midtrans — pastikan urutan ini benar
        \Midtrans\Config::$serverKey    = $this->midtransConfig->serverKey;
        \Midtrans\Config::$isProduction = $this->midtransConfig->isProduction;
        \Midtrans\Config::$isSanitized  = true;
        \Midtrans\Config::$is3ds        = true;
    }

    // =============================================
    // BAYAR SEWA PEMINJAMAN
    // =============================================
    public function bayarSewa($id_peminjaman)
    {
        if (!session()->get('ses_id')) {
            session()->setFlashdata('error', 'Silahkan login terlebih dahulu!');
            return redirect()->to(base_url('user/login-user'));
        }

        $userId          = session()->get('ses_id');
        $detailPeminjaman = $this->modelPeminjaman->getDetailPeminjaman($id_peminjaman);

        if (!$detailPeminjaman) {
            session()->setFlashdata('error', 'Data peminjaman tidak ditemukan!');
            return redirect()->to(base_url('user/peminjaman'));
        }

        // Cek apakah sudah bayar sewa
        $sudahBayar = $this->modelPembayaran->getByPeminjaman($id_peminjaman, 'sewa');
        if ($sudahBayar && $sudahBayar['status_bayar'] === 'success') {
            session()->setFlashdata('error', 'Sewa buku ini sudah dibayar!');
            return redirect()->to(base_url('user/detail-peminjaman/' . $id_peminjaman));
        }

        $anggota      = $this->modelAnggota->find($userId);
        $hargaBuku = $detailPeminjaman['harga_buku'] ?? 0;
        $jumlahBayar = $hargaBuku * $detailPeminjaman['total_pinjam'];

        // Generate ID pembayaran
        $hasil = $this->modelPembayaran->autoNumber();
        $id_pembayaran = !$hasil || !$hasil['max_id']
            ? 'PAY001'
            : 'PAY' . sprintf('%03d', (int)substr($hasil['max_id'], 3) + 1);

        $orderId = 'SEWA-' . $id_peminjaman . '-' . time();

        // Simpan ke DB dulu dengan status pending
        $this->modelPembayaran->insert([
            'id_pembayaran'  => $id_pembayaran,
            'id_peminjaman'  => $id_peminjaman,
            'id_anggota'     => $userId,
            'jenis_bayar'    => 'sewa',
            'jumlah_bayar'   => $jumlahBayar,
            'status_bayar'   => 'pending',
            'midtrans_order' => $orderId,
            'created_at'     => date('Y-m-d H:i:s'),
            'updated_at'     => date('Y-m-d H:i:s'),
        ]);

        // Buat Snap Token
        $params = [
            'transaction_details' => [
                'order_id'     => $orderId,
                'gross_amount' => $jumlahBayar,
            ],
            'customer_details' => [
                'first_name' => $anggota['nama_anggota'],
                'email'      => $anggota['email'],
                'phone'      => $anggota['no_tlp'],
            ],
            'item_details' => [
                [
                    'id'       => $id_peminjaman,
                    'price'    => $this->midtransConfig->biayaSewa,
                    'quantity' => $detailPeminjaman['total_pinjam'],
                    'name'     => 'Sewa: ' . substr($detailPeminjaman['judul_buku'], 0, 40),
                ]
            ],
        ];

        try {
            $snapToken = \Midtrans\Snap::getSnapToken($params);

            // Simpan snap token
            $this->modelPembayaran->where('midtrans_order', $orderId)
                ->set(['snap_token' => $snapToken, 'updated_at' => date('Y-m-d H:i:s')])
                ->update();

            $data = [
                'user'             => $anggota,
                'detail_peminjaman'=> $detailPeminjaman,
                'jumlah_bayar'     => $jumlahBayar,
                'snap_token'       => $snapToken,
                'client_key'       => $this->midtransConfig->clientKey,
                'order_id'         => $orderId,
                'jenis_bayar'      => 'sewa',
                'pages'            => 'peminjaman',
            ];

            return view('User/Template/header', $data)
                 . view('User/Template/sidebar', $data)
                 . view('User/Payment/payment', $data)
                 . view('User/Template/footer');

        } catch (\Exception $e) {
            session()->setFlashdata('error', 'Gagal membuat transaksi: ' . $e->getMessage());
            return redirect()->to(base_url('user/detail-peminjaman/' . $id_peminjaman));
        }
    }

    // =============================================
    // BAYAR DENDA
    // =============================================
    public function bayarDenda($id_peminjaman)
    {
        if (!session()->get('ses_id')) {
            session()->setFlashdata('error', 'Silahkan login terlebih dahulu!');
            return redirect()->to(base_url('user/login-user'));
        }

        $userId           = session()->get('ses_id');
        $detailPeminjaman = $this->modelPeminjaman->getDetailPeminjaman($id_peminjaman);

        if (!$detailPeminjaman) {
            session()->setFlashdata('error', 'Data peminjaman tidak ditemukan!');
            return redirect()->to(base_url('user/denda-user'));
        }

        // Hitung denda
        $tglKembali  = new \DateTime($detailPeminjaman['tgl_kembali']);
        $tglSekarang = new \DateTime();
        $hariTelat   = $tglSekarang > $tglKembali
            ? $tglSekarang->diff($tglKembali)->days
            : 0;

        // Cek sudah bayar sebagian
        $sudahBayar   = $this->modelPembayaran->getByPeminjaman($id_peminjaman, 'denda');
        $dendaDibayar = $sudahBayar ? (float)$sudahBayar['jumlah_bayar'] : 0;
        $totalDenda   = $hariTelat * $this->midtransConfig->dendaPerHari;
        $sisaDenda    = $totalDenda - $dendaDibayar;

        if ($sisaDenda <= 0) {
            session()->setFlashdata('error', 'Denda sudah lunas!');
            return redirect()->to(base_url('user/detail-denda/' . $id_peminjaman));
        }

        $anggota = $this->modelAnggota->find($userId);

        // Generate ID pembayaran
        $hasil = $this->modelPembayaran->autoNumber();
        $id_pembayaran = !$hasil || !$hasil['max_id']
            ? 'PAY001'
            : 'PAY' . sprintf('%03d', (int)substr($hasil['max_id'], 3) + 1);

        $orderId = 'DENDA-' . $id_peminjaman . '-' . time();

        // Simpan ke DB
        $this->modelPembayaran->insert([
            'id_pembayaran'  => $id_pembayaran,
            'id_peminjaman'  => $id_peminjaman,
            'id_anggota'     => $userId,
            'jenis_bayar'    => 'denda',
            'jumlah_bayar'   => $sisaDenda,
            'status_bayar'   => 'pending',
            'midtrans_order' => $orderId,
            'created_at'     => date('Y-m-d H:i:s'),
            'updated_at'     => date('Y-m-d H:i:s'),
        ]);

        $params = [
            'transaction_details' => [
                'order_id'     => $orderId,
                'gross_amount' => $sisaDenda,
            ],
            'customer_details' => [
                'first_name' => $anggota['nama_anggota'],
                'email'      => $anggota['email'],
                'phone'      => $anggota['no_tlp'],
            ],
            'item_details' => [
                [
                    'id'       => 'DENDA-' . $id_peminjaman,
                    'price'    => $this->midtransConfig->dendaPerHari,
                    'quantity' => $hariTelat,
                    'name'     => 'Denda Terlambat: ' . substr($detailPeminjaman['judul_buku'], 0, 30),
                ]
            ],
        ];

        try {
            $snapToken = \Midtrans\Snap::getSnapToken($params);

            $this->modelPembayaran->where('midtrans_order', $orderId)
                ->set(['snap_token' => $snapToken, 'updated_at' => date('Y-m-d H:i:s')])
                ->update();

            $data = [
                'user'             => $anggota,
                'detail_peminjaman'=> $detailPeminjaman,
                'jumlah_bayar'     => $sisaDenda,
                'snap_token'       => $snapToken,
                'client_key'       => $this->midtransConfig->clientKey,
                'order_id'         => $orderId,
                'jenis_bayar'      => 'denda',
                'hari_telat'       => $hariTelat,
                'pages'            => 'denda',
            ];

            return view('User/Template/header', $data)
                 . view('User/Template/sidebar', $data)
                 . view('User/Payment/payment', $data)
                 . view('User/Template/footer');

        } catch (\Exception $e) {
            session()->setFlashdata('error', 'Gagal membuat transaksi: ' . $e->getMessage());
            return redirect()->to(base_url('user/detail-denda/' . $id_peminjaman));
        }
    }

    // =============================================
    // CALLBACK / NOTIFICATION dari Midtrans
    // =============================================
    public function notification()
    {
        $notif = new \Midtrans\Notification();

        $orderId       = $notif->order_id;
        $statusCode    = $notif->status_code;
        $grossAmount   = $notif->gross_amount;
        $signatureKey  = $notif->signature_key;
        $transStatus   = $notif->transaction_status;
        $fraudStatus   = $notif->fraud_status ?? 'accept';

        // Validasi signature
        $serverKey = $this->midtransConfig->serverKey;
        $mySignature = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);

        if ($signatureKey !== $mySignature) {
            return $this->response->setStatusCode(403)->setJSON(['message' => 'Invalid signature']);
        }

        $pembayaran = $this->modelPembayaran->getByOrderId($orderId);
        if (!$pembayaran) {
            return $this->response->setStatusCode(404)->setJSON(['message' => 'Order not found']);
        }

        // Tentukan status
        $statusBayar = 'pending';
        if ($transStatus == 'capture' || $transStatus == 'settlement') {
            $statusBayar = ($fraudStatus == 'accept') ? 'success' : 'failed';
        } elseif (in_array($transStatus, ['cancel', 'deny', 'expire'])) {
            $statusBayar = 'failed';
        } elseif ($transStatus == 'pending') {
            $statusBayar = 'pending';
        }

        // Update status pembayaran
        $this->modelPembayaran->where('midtrans_order', $orderId)
            ->set([
                'status_bayar' => $statusBayar,
                'updated_at'   => date('Y-m-d H:i:s')
            ])
            ->update();

        // Jika sukses, update tabel terkait
        if ($statusBayar === 'success') {
            $this->handleSuccessPayment($pembayaran);
        }

        return $this->response->setJSON(['message' => 'OK']);
    }

    private function handleSuccessPayment($pembayaran)
    {
        $modelPeminjaman   = new M_Peminjaman();
        $modelPengembalian = new M_Pengembalian();

        if ($pembayaran['jenis_bayar'] === 'sewa') {

            // Update status peminjaman dari "Menunggu Pembayaran" → "Berjalan"
            $modelPeminjaman->updateDataPeminjaman(
                [
                    'status_transaksi' => 'Berjalan',
                    'status_bayar'     => 'lunas',
                    'updated_at'       => date('Y-m-d H:i:s')
                ],
                ['id_peminjaman' => $pembayaran['id_peminjaman']]
            );

        } elseif ($pembayaran['jenis_bayar'] === 'denda') {

            $pengembalian = $modelPengembalian
                ->where('id_peminjaman', $pembayaran['id_peminjaman'])
                ->first();

            if ($pengembalian) {
                $dendaBaru = (float)$pengembalian['denda'] 
                        + (float)$pembayaran['jumlah_bayar'];
                $modelPengembalian->update(
                    $pengembalian['id_pengembalian'],
                    [
                        'denda'      => $dendaBaru,
                        'updated_at' => date('Y-m-d H:i:s')
                    ]
                );
            }
        }
    }

    // =============================================
    // HALAMAN SUKSES & GAGAL
    // =============================================
    public function sukses($id_peminjaman)
    {
        $userId  = session()->get('ses_id');
        $anggota = $this->modelAnggota->find($userId);

        $data = [
            'user'          => $anggota,
            'id_peminjaman' => $id_peminjaman,
            'pages'         => 'peminjaman',
        ];

        session()->setFlashdata('success', 'Pembayaran berhasil! Terima kasih.');
        return redirect()->to(base_url('user/detail-peminjaman/' . $id_peminjaman));
    }

    public function gagal($id_peminjaman)
    {
        session()->setFlashdata('error', 'Pembayaran gagal atau dibatalkan.');
        return redirect()->to(base_url('user/detail-peminjaman/' . $id_peminjaman));
    }
    
    // =============================================
    // HALAMAN BAYAR — tampilkan halaman dengan tombol
    // =============================================
    public function halamanBayar($id_peminjaman)
    {
        if (!session()->get('ses_id')) {
            return redirect()->to(base_url('user/login-user'));
        }

        $userId           = session()->get('ses_id');
        $detailPeminjaman = $this->modelPeminjaman
                                ->getDetailPeminjaman($id_peminjaman);
        $anggota          = $this->modelAnggota->find($userId);

        if (!$detailPeminjaman) {
            session()->setFlashdata('error', 'Data peminjaman tidak ditemukan!');
            return redirect()->to(base_url('user/peminjaman'));
        }

        // Hitung jumlah bayar sesuai jenis
        $jenis       = $this->request->getGet('jenis') ?? 'sewa';
        $jumlahBayar = 0;
        $hariTelat   = 0;

        if ($jenis === 'sewa') {
            $hargaBuku = $detailPeminjaman['harga_buku'] ?? 0;
            $jumlahBayar = $hargaBuku * $detailPeminjaman['total_pinjam'];
        }
        elseif ($jenis === 'denda') {
            $tglKembali  = new \DateTime($detailPeminjaman['tgl_kembali']);
            $tglSekarang = new \DateTime();
            $hariTelat   = $tglSekarang > $tglKembali
                ? $tglSekarang->diff($tglKembali)->days
                : 0;

            // Kurangi yang sudah dibayar
            $sudahBayar  = $this->modelPembayaran
                                ->getByPeminjaman($id_peminjaman, 'denda');
            $dendaDibayar = $sudahBayar 
                            ? (float)$sudahBayar['jumlah_bayar'] 
                            : 0;
            $jumlahBayar  = ($hariTelat * $this->midtransConfig->dendaPerHari) 
                            - $dendaDibayar;
        }

        $data = [
            'user'              => $anggota,
            'detail_peminjaman' => $detailPeminjaman,
            'jumlah_bayar'      => $jumlahBayar,
            'jenis_bayar'       => $jenis,
            'hari_telat'        => $hariTelat,
            'client_key'        => $this->midtransConfig->clientKey,
            'pages'             => 'peminjaman',
        ];

        return view('User/Template/header', $data)
            . view('User/Template/sidebar', $data)
            . view('User/Payment/payment', $data)
            . view('User/Template/footer');
    }

    // =============================================
    // GET SNAP TOKEN — dipanggil via AJAX
    // =============================================
    public function getSnapToken()
    {
        if (!session()->get('ses_id')) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Silahkan login terlebih dahulu'
            ]);
        }

        $userId       = session()->get('ses_id');
        $idPeminjaman = $this->request->getPost('id_peminjaman');
        $jenisBayar   = $this->request->getPost('jenis_bayar');
        $hargaBuku = $detailPeminjaman['harga_buku'] ?? 0;
        $jumlahBayar = $hargaBuku * $detailPeminjaman['total_pinjam'];

        $detailPeminjaman = $this->modelPeminjaman
                                ->getDetailPeminjaman($idPeminjaman);
        $anggota          = $this->modelAnggota->find($userId);

        if (!$detailPeminjaman) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Data peminjaman tidak ditemukan'
            ]);
        }

        // Generate ID pembayaran
        $hasil = $this->modelPembayaran->autoNumber();
        $idPembayaran = !$hasil || !$hasil['max_id']
            ? 'PAY001'
            : 'PAY' . sprintf('%03d', (int)substr($hasil['max_id'], 3) + 1);

        $orderId = strtoupper($jenisBayar) . '-' . $idPeminjaman . '-' . time();

        // Parameter Midtrans
        $itemName = $jenisBayar === 'sewa'
            ? 'Sewa: ' . substr($detailPeminjaman['judul_buku'], 0, 40)
            : 'Denda: ' . substr($detailPeminjaman['judul_buku'], 0, 38);

        $params = [
            'transaction_details' => [
                'order_id'     => $orderId,
                'gross_amount' => (int) $jumlahBayar,
            ],
            'customer_details' => [
                'first_name' => $anggota['nama_anggota'],
                'email'      => $anggota['email'],
                'phone'      => $anggota['no_tlp'],
            ],
            'item_details' => [
                [
                    'id'       => $idPeminjaman,
                    'price'    => (int) $jumlahBayar,
                    'quantity' => 1,
                    'name'     => $itemName,
                ]
            ],
        ];

        try {
            // Minta snap token ke Midtrans
            $snapToken = \Midtrans\Snap::getSnapToken($params);

            // Simpan ke database
            $this->modelPembayaran->insert([
                'id_pembayaran'  => $idPembayaran,
                'id_peminjaman'  => $idPeminjaman,
                'id_anggota'     => $userId,
                'jenis_bayar'    => $jenisBayar,
                'jumlah_bayar'   => $jumlahBayar,
                'status_bayar'   => 'pending',
                'snap_token'     => $snapToken,
                'midtrans_order' => $orderId,
                'created_at'     => date('Y-m-d H:i:s'),
                'updated_at'     => date('Y-m-d H:i:s'),
            ]);

            return $this->response->setJSON([
                'status'     => 'success',
                'snap_token' => $snapToken,
                'order_id'   => $orderId,
            ]);

        } catch (\Exception $e) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }

    // =============================================
    // GET TOKEN INLINE — khusus dari detail-peminjaman
    // tanpa pindah halaman
    // =============================================
    public function getSnapTokenInline()
    {
            log_message('debug', '=== MIDTRANS DEBUG ===');
            log_message('debug', 'Server Key: ' . \Midtrans\Config::$serverKey);
            log_message('debug', 'isProduction: ' . (\Midtrans\Config::$isProduction ? 'true' : 'false'));

        if (!session()->get('ses_id')) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Silahkan login terlebih dahulu'
            ]);
        }

        $userId       = session()->get('ses_id');
        $idPeminjaman = $this->request->getPost('id_peminjaman');
        $jenisBayar   = $this->request->getPost('jenis_bayar') ?? 'sewa';

        $detailPeminjaman = $this->modelPeminjaman
                                ->getDetailPeminjaman($idPeminjaman);
        $anggota          = $this->modelAnggota->find($userId);

        if (!$detailPeminjaman) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Data peminjaman tidak ditemukan'
            ]);
        }

        // Cek apakah sudah ada token pending yang bisa dipakai ulang
        $sudahAda = $this->modelPembayaran
                        ->getByPeminjaman($idPeminjaman, $jenisBayar);

        if ($sudahAda 
            && $sudahAda['status_bayar'] === 'pending' 
            && !empty($sudahAda['snap_token'])) 
        {
            // Pakai token lama yang masih pending
            return $this->response->setJSON([
                'status'      => 'success',
                'snap_token'  => $sudahAda['snap_token'],
                'order_id'    => $sudahAda['midtrans_order'],
                'jumlah_bayar'=> $sudahAda['jumlah_bayar'],
            ]);
        }

        // Hitung jumlah bayar
        $hargaBuku = $detailPeminjaman['harga_buku'] ?? 0;
        $jumlahBayar = $hargaBuku * $detailPeminjaman['total_pinjam'];

        // Generate ID pembayaran
        $hasil = $this->modelPembayaran->autoNumber();
        $idPembayaran = !$hasil || !$hasil['max_id']
            ? 'PAY001'
            : 'PAY' . sprintf('%03d', (int)substr($hasil['max_id'], 3) + 1);

        $orderId = 'SEWA-' . $idPeminjaman . '-' . time();

        $params = [
            'transaction_details' => [
                'order_id'     => $orderId,
                'gross_amount' => (int) $jumlahBayar,
            ],
            'customer_details' => [
                'first_name' => $anggota['nama_anggota'],
                'email'      => $anggota['email'],
                'phone'      => $anggota['no_tlp'],
            ],
            'item_details' => [
                [
                    'id'       => $idPeminjaman,
                    'price'    => (int) $jumlahBayar,
                    'quantity' => 1,
                    'name'     => 'Sewa: ' . substr(
                                    $detailPeminjaman['judul_buku'], 0, 40
                                ),
                ]
            ],
        ];

        try {
            $snapToken = \Midtrans\Snap::getSnapToken($params);

            // Simpan ke DB
            $this->modelPembayaran->insert([
                'id_pembayaran'  => $idPembayaran,
                'id_peminjaman'  => $idPeminjaman,
                'id_anggota'     => $userId,
                'jenis_bayar'    => $jenisBayar,
                'jumlah_bayar'   => $jumlahBayar,
                'status_bayar'   => 'pending',
                'snap_token'     => $snapToken,
                'midtrans_order' => $orderId,
                'created_at'     => date('Y-m-d H:i:s'),
                'updated_at'     => date('Y-m-d H:i:s'),
            ]);

            return $this->response->setJSON([
                'status'       => 'success',
                'snap_token'   => $snapToken,
                'order_id'     => $orderId,
                'jumlah_bayar' => $jumlahBayar,
            ]);

        } catch (\Exception $e) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }

    public function cekLibrary()
    {
        if (class_exists('\Midtrans\Config')) {
            echo 'Library Midtrans OK';
        } else {
            echo 'Library Midtrans TIDAK DITEMUKAN';
        }
    }

    public function testKoneksi()
    {
        try {
            // Coba buat token sederhana
            $params = [
                'transaction_details' => [
                    'order_id'     => 'TEST-' . time(),
                    'gross_amount' => 10000,
                ],
                'customer_details' => [
                    'first_name' => 'Test User',
                    'email'      => 'test@test.com',
                ],
            ];

            $token = \Midtrans\Snap::getSnapToken($params);
            echo 'BERHASIL! Token: ' . $token;

        } catch (\Exception $e) {
            echo 'GAGAL: ' . $e->getMessage();
        }
    }

    // =============================================
    // CEK STATUS INLINE — update DB & return status
    // =============================================
    public function cekStatusInline()
    {
        $orderId      = $this->request->getPost('order_id');
        $idPeminjaman = $this->request->getPost('id_peminjaman');

        if (!$orderId) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Order ID tidak ditemukan'
            ]);
        }

        try {
            // Tanya langsung ke Midtrans
            $statusMidtrans = \Midtrans\Transaction::status($orderId);
            $transStatus    = $statusMidtrans->transaction_status;
            $fraudStatus    = $statusMidtrans->fraud_status ?? 'accept';

            $statusBayar = 'pending';
            if ($transStatus == 'capture' || $transStatus == 'settlement') {
                $statusBayar = ($fraudStatus == 'accept') ? 'success' : 'failed';
            } elseif (in_array($transStatus, ['cancel', 'deny', 'expire'])) {
                $statusBayar = 'failed';
            }

            // Update tabel pembayaran
            $this->modelPembayaran
                ->where('midtrans_order', $orderId)
                ->set([
                    'status_bayar' => $statusBayar,
                    'updated_at'   => date('Y-m-d H:i:s')
                ])
                ->update();

            // Jika sukses, update status peminjaman
            if ($statusBayar === 'success') {
                $pembayaran = $this->modelPembayaran->getByOrderId($orderId);
                
                // UPDATE STATUS PEMINJAMAN
                $modelPeminjaman = new \App\Models\M_Peminjaman();
                $updateResult = $modelPeminjaman
                    ->where('id_peminjaman', $pembayaran['id_peminjaman'])
                    ->set([
                        'status_transaksi' => 'Berjalan',
                        'status_bayar' => 'lunas',
                        'updated_at' => date('Y-m-d H:i:s')
                    ])
                    ->update();
                
                log_message('debug', 'Update peminjaman result: ' . ($updateResult ? 'success' : 'failed'));
            }

            return $this->response->setJSON([
                'status'       => 'success',
                'status_bayar' => $statusBayar,
                'trans_status' => $transStatus,
            ]);

        } catch (\Exception $e) {
            log_message('error', 'cekStatusInline error: ' . $e->getMessage());
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }

    // =============================================
    // CEK STATUS — dipanggil setelah popup tutup
    // =============================================
    public function cekStatus()
    {
        $orderId    = $this->request->getPost('order_id');
        $idPeminjaman = $this->request->getPost('id_peminjaman');

        if (!$orderId) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Order ID tidak ditemukan'
            ]);
        }

        try {
            // Tanya langsung ke Midtrans
            $statusMidtrans = \Midtrans\Transaction::status($orderId);
            $transStatus    = $statusMidtrans->transaction_status;
            $fraudStatus    = $statusMidtrans->fraud_status ?? 'accept';

            $statusBayar = 'pending';
            if ($transStatus == 'capture' || $transStatus == 'settlement') {
                $statusBayar = ($fraudStatus == 'accept') ? 'success' : 'failed';
            } elseif (in_array($transStatus, ['cancel', 'deny', 'expire'])) {
                $statusBayar = 'failed';
            }

            // Update database
            $this->modelPembayaran
                ->where('midtrans_order', $orderId)
                ->set([
                    'status_bayar' => $statusBayar,
                    'updated_at'   => date('Y-m-d H:i:s')
                ])
                ->update();

            // Jika sukses update tabel terkait
            if ($statusBayar === 'success') {
                $pembayaran = $this->modelPembayaran->getByOrderId($orderId);
                $this->handleSuccessPayment($pembayaran);
            }

            return $this->response->setJSON([
                'status'       => 'success',
                'status_bayar' => $statusBayar,
                'trans_status' => $transStatus,
            ]);

        } catch (\Exception $e) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }
}