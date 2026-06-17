<main id="main" class="main">
    <div class="pagetitle">
        <h1>Peminjaman</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="dashboard">Dashboard</a></li>
                <li class="breadcrumb-item">Peminjaman</li>
                <li class="breadcrumb-item active">Detail Peminjaman</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->

    <?php
        $tgl_kembali = new DateTime($detail_peminjaman['tgl_kembali']);
        $now = new DateTime();
        $diff = $now->diff($tgl_kembali);
        $sisa_hari = (int)$diff->format('%R%a'); 
    ?>

    <div class="card shadow-sm p-4 bg-white rounded mb-4">
        <h3 class="mb-2">Informasi Peminjaman</h3>
        <hr>

        <div class="row">
            <!-- Informasi Anggota -->
            <div class="col-md-6">
                <h5 class="card-title fw-semibold mb-4">Data Anggota</h5>
                <table class="table table-borderless">
                    <tr>
                        <td><h6>Nama Anggota</h6></td>
                        <td>:</td>
                        <td><h6><?= $detail_peminjaman['nama_anggota'] ?? 'Data tidak tersedia'; ?></h6></td>
                    </tr>
                    <tr>
                        <td><h6>Email</h6></td>
                        <td>:</td>
                        <td><h6><?= $detail_peminjaman['email'] ?? 'Data tidak tersedia'; ?></h6></td>
                    </tr>
                    <tr>
                        <td><h6>Nomor Telepon</h6></td>
                        <td>:</td>
                        <td><h6><?= $detail_peminjaman['no_tlp'] ?? 'Data tidak tersedia'; ?></h6></td>
                    </tr>
                    <tr>
                        <td><h6>Alamat</h6></td>
                        <td>:</td>
                        <td><h6><?= $detail_peminjaman['alamat'] ?? 'Data tidak tersedia'; ?></h6></td>
                    </tr>
                </table>
            </div>

            <!-- Informasi Buku -->
            <div class="col-md-6">
                <h5 class="card-title fw-semibold mb-4">Data Buku</h5>
                <table class="table table-borderless">
                    <tr>
                        <td><h6>Judul Buku</h6></td>
                        <td>:</td>
                        <td><h6><?= $detail_peminjaman['judul_buku'] ?? 'Data tidak tersedia'; ?></h6></td>
                    </tr>
                    <tr>
                        <td><h6>Pengarang</h6></td>
                        <td>:</td>
                        <td><h6><?= $detail_peminjaman['pengarang'] ?? 'Data tidak tersedia'; ?></h6></td>
                    </tr>
                    <tr>
                        <td><h6>Penerbit</h6></td>
                        <td>:</td>
                        <td><h6><?= $detail_peminjaman['penerbit'] ?? 'Data tidak tersedia'; ?></h6></td>
                    </tr>
                    <tr>
                        <td><h6>Kategori</h6></td>
                        <td>:</td>
                        <td><h6><?= $detail_peminjaman['nama_kategori'] ?? 'Data tidak tersedia'; ?></h6></td>
                    </tr>
                    <tr>
                        <td><h6>Harga Buku</h6></td>
                        <td>:</td>
                        <td>
                            <h6 class="fw-bold text-success">
                                Rp <?= isset($detail_peminjaman['harga_buku']) 
                                        ? number_format($detail_peminjaman['harga_buku'], 0, ',', '.') 
                                        : '0'; ?>
                            </h6>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <!-- Grid Layout -->
    <div class="row mb-4">
        <!-- Left Column -->
        <div class="col-md-9">
            <div class="row">
                <div class="col-md-4">
                    <div class="card shadow-sm p-4 bg-white rounded text-center">
                        <h5>Total Pinjam</h5>
                        <p><?= $detail_peminjaman['total_pinjam']; ?></p>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card shadow-sm p-4 bg-white rounded text-center">
                        <h5>Status</h5>
                        <p>
                            <?php if ($detail_peminjaman['status_transaksi'] == 'Selesai'): ?>
                                <span class="badge bg-success">Selesai</span>
                            <?php elseif ($detail_peminjaman['status_transaksi'] == 'Menunggu Pembayaran'): ?>
                                <span class="badge bg-warning text-dark">Menunggu Pembayaran</span>
                            <?php elseif ($detail_peminjaman['status_transaksi'] == 'Berjalan'): ?>
                                <span class="badge bg-primary">Berjalan</span>
                            <?php elseif ($sisa_hari < 0): ?>
                                <span class="badge bg-danger">Terlambat</span>
                            <?php else: ?>
                                <span class="badge bg-secondary"><?= $detail_peminjaman['status_transaksi'] ?? 'Unknown'; ?></span>
                            <?php endif; ?>
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card shadow-sm p-4 bg-white rounded text-center">
                        <h5>Deadline</h5>
                        <p>
                            <?php
                            if ($detail_peminjaman['status_transaksi'] == 'Selesai') {
                                echo "Sudah Dikembalikan";
                            } elseif ($sisa_hari > 0) {
                                echo "$sisa_hari Hari lagi";
                            } elseif ($sisa_hari < 0) {
                                echo "Terlambat " . abs($sisa_hari) . " Hari";
                            } else {
                                echo "Hari ini";
                            }
                            ?>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Dates -->
            <div class="row mt-3">
                <div class="col-md-6">
                    <div class="card shadow-sm p-4 bg-white rounded text-center">
                        <h5>Waktu Peminjaman</h5>
                        <p><?= date('d F Y', strtotime($detail_peminjaman['tgl_pinjam'])); ?></p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card shadow-sm p-4 bg-white rounded text-center">
                        <h5>Waktu Pengembalian</h5>
                        <p><?= date('d F Y', strtotime($detail_peminjaman['tgl_kembali'])); ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- QR Code Column -->
        <div class="col-md-3 d-flex align-items-stretch">
            <div class="card shadow-sm p-4 bg-white rounded text-center d-flex flex-column justify-content-center align-items-center w-100">
                <h5>QR Code</h5>
                <img src="<?= $namaQR; ?>" alt="QR Code" class="img-fluid mb-2" style="max-width: 150px;">
                <p><small>UID: <?= $detail_peminjaman['id_peminjaman']; ?></small></p>
            </div>
        </div>
    </div>

    <!-- Tombol Aksi -->
    <div class="d-flex justify-content-end mt-4 gap-2 flex-wrap">
        <?php
        // Cek status bayar sewa
        $modelBayar  = new \App\Models\M_Pembayaran();
        $statusSewa  = $modelBayar->getByPeminjaman(
                        $detail_peminjaman['id_peminjaman'], 'sewa'
                    );
        $sudahLunas  = $statusSewa && $statusSewa['status_bayar'] === 'success';
        $isPending   = $statusSewa && $statusSewa['status_bayar'] === 'pending';
        $hargaBuku   = $detail_peminjaman['harga_buku'] ?? 0;
        $totalBayar  = $hargaBuku * $detail_peminjaman['total_pinjam'];
        
        // CEK ULANG STATUS DARI TABEL PEMINJAMAN LANGSUNG
        $statusPeminjaman = $detail_peminjaman['status_transaksi'] ?? '';
        $isBerjalan = ($statusPeminjaman === 'Berjalan');
        $isSelesai = ($statusPeminjaman === 'Selesai');
        $isMenungguPembayaran = ($statusPeminjaman === 'Menunggu Pembayaran');
        ?>

        <?php if ($isSelesai): ?>
            <span class="btn btn-success disabled">
                <i class="bi bi-check-circle me-1"></i> Peminjaman Selesai
            </span>

        <?php elseif ($isBerjalan): ?>
            <!-- Tombol Kembalikan Buku untuk status Berjalan -->
            <button type="button" 
                    class="btn btn-primary"
                    data-bs-toggle="modal" 
                    data-bs-target="#confirmationModal">
                <i class="bi bi-arrow-return-left me-1"></i> Kembalikan Buku
            </button>

        <?php elseif ($sudahLunas && !$isBerjalan): ?>
            <!-- Jika sudah lunas tapi status belum Berjalan, tampilkan tombol refresh status -->
            <button type="button" 
                    id="btn-refresh-status"
                    class="btn btn-info fw-bold"
                    data-id-peminjaman="<?= $detail_peminjaman['id_peminjaman']; ?>">
                <i class="bi bi-arrow-repeat me-1"></i> Refresh Status
            </button>

        <?php elseif ($isMenungguPembayaran || $isPending): ?>
            <!-- Belum bayar, tampilkan tombol Bayar Sewa dengan harga buku -->
            <button type="button" 
                    id="btn-bayar-sewa"
                    class="btn btn-success fw-bold"
                    data-id-peminjaman="<?= $detail_peminjaman['id_peminjaman']; ?>"
                    data-total-bayar="<?= $totalBayar; ?>">
                <i class="bi bi-wallet2 me-1"></i> Bayar Sewa (Rp <?= number_format($totalBayar, 0, ',', '.'); ?>)
            </button>

        <?php endif; ?>

        <a href="<?= base_url('user/peminjaman'); ?>" class="btn btn-secondary">Kembali</a>
    </div>

    <!-- Modal Konfirmasi Pengembalian Buku -->
    <div class="modal fade" id="confirmationModal" tabindex="-1" aria-labelledby="confirmationModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmationModalLabel">Konfirmasi Pengembalian Buku</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Apakah Anda yakin ingin mengembalikan buku ini?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <a href="<?= base_url('user/proses-pengembalian/' . $detail_peminjaman['id_peminjaman']); ?>" class="btn btn-primary">Kembalikan</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Loading Overlay -->
    <div id="payment-overlay" 
        style="display:none; position:fixed; top:0; left:0; 
                width:100%; height:100%; background:rgba(0,0,0,0.7); 
                z-index:9998; align-items:center; justify-content:center;">
        <div class="text-center text-white">
            <div class="spinner-border mb-3" role="status" style="width: 3rem; height: 3rem;">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p id="overlay-text" class="fw-bold fs-5">Memproses pembayaran...</p>
        </div>
    </div>

    <!-- Toast Notifikasi -->
    <div class="position-fixed top-0 end-0 p-3" style="z-index: 9999">
        <div id="toast-bayar" class="toast align-items-center border-0" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body fw-bold" id="toast-pesan"></div>
                <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    </div>

    <!-- Midtrans Snap.js -->
    <script src="https://app.sandbox.midtrans.com/snap/snap.js"
            data-client-key="<?= (new \Config\Midtrans())->clientKey; ?>">
    </script>

    <script>
    // =============================================
    // Fungsi Bayar Sewa
    // =============================================
    const btnBayarSewa = document.getElementById('btn-bayar-sewa');

    if (btnBayarSewa) {
        btnBayarSewa.addEventListener('click', function () {

            const idPeminjaman = this.getAttribute('data-id-peminjaman');
            const csrfToken    = '<?= csrf_hash(); ?>';
            const csrfName     = '<?= csrf_token(); ?>';

            tampilOverlay('Memuat pembayaran...');

            fetch('<?= base_url('payment/get-token-inline'); ?>', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: new URLSearchParams({
                    [csrfName]    : csrfToken,
                    id_peminjaman : idPeminjaman,
                    jenis_bayar   : 'sewa',
                })
            })
            .then(res => res.json())
            .then(function (data) {
                sembunyiOverlay();

                if (data.status !== 'success') {
                    tampilToast('danger', 'Gagal: ' + data.message);
                    return;
                }

                const snapToken = data.snap_token;
                const orderId   = data.order_id;

                window.snap.pay(snapToken, {

                    onSuccess: function (result) {
                        tampilOverlay('Mengkonfirmasi pembayaran...');

                        fetch('<?= base_url('payment/cek-status-inline'); ?>', {
                            method: 'POST',
                            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                            body: new URLSearchParams({
                                [csrfName]    : csrfToken,
                                order_id      : orderId,
                                id_peminjaman : idPeminjaman,
                            })
                        })
                        .then(res => res.json())
                        .then(function (res) {
                            sembunyiOverlay();

                            if (res.status_bayar === 'success') {
                                tampilToast('success', 
                                    '✅ Pembayaran berhasil! Status menjadi Berjalan.');
                                
                                setTimeout(function () {
                                    location.reload();
                                }, 2000);
                            } else {
                                tampilToast('warning', 
                                    '⏳ Pembayaran pending. Silakan cek status nanti.');
                            }
                        })
                        .catch(function () {
                            sembunyiOverlay();
                            tampilToast('danger', 'Gagal mengupdate status.');
                        });
                    },

                    onPending: function (result) {
                        tampilToast('warning', 
                            '⏳ Pembayaran pending. Selesaikan pembayaran Anda.');
                    },

                    onError: function (result) {
                        tampilToast('danger', '❌ Pembayaran gagal. Silakan coba lagi.');
                    },

                    onClose: function () {
                        tampilToast('info', 'Popup ditutup. Klik "Bayar Sewa" untuk mencoba lagi.');
                    }
                });
            })
            .catch(function (err) {
                sembunyiOverlay();
                tampilToast('danger', 'Terjadi kesalahan. Coba lagi.');
                console.error(err);
            });
        });
    }

    // =============================================
    // Fungsi Refresh Status (jika sudah bayar tapi status belum update)
    // =============================================
    const btnRefreshStatus = document.getElementById('btn-refresh-status');

    if (btnRefreshStatus) {
        btnRefreshStatus.addEventListener('click', function () {
            const idPeminjaman = this.getAttribute('data-id-peminjaman');
            const csrfToken    = '<?= csrf_hash(); ?>';
            const csrfName     = '<?= csrf_token(); ?>';

            tampilOverlay('Memeriksa status pembayaran...');

            // Cari order_id dari pembayaran terakhir
            fetch('<?= base_url('payment/get-last-order/' . $detail_peminjaman['id_peminjaman']); ?>')
                .then(res => res.json())
                .then(function (data) {
                    if (data.status === 'success' && data.order_id) {
                        return fetch('<?= base_url('payment/cek-status-inline'); ?>', {
                            method: 'POST',
                            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                            body: new URLSearchParams({
                                [csrfName]    : csrfToken,
                                order_id      : data.order_id,
                                id_peminjaman : idPeminjaman,
                            })
                        });
                    } else {
                        throw new Error('Order ID tidak ditemukan');
                    }
                })
                .then(res => res.json())
                .then(function (res) {
                    sembunyiOverlay();
                    
                    if (res.status_bayar === 'success') {
                        tampilToast('success', '✅ Status berhasil diupdate!');
                        setTimeout(function () {
                            location.reload();
                        }, 1500);
                    } else {
                        tampilToast('warning', 'Status masih: ' + (res.status_bayar || 'pending'));
                    }
                })
                .catch(function (err) {
                    sembunyiOverlay();
                    tampilToast('danger', 'Gagal mengecek status: ' + err.message);
                });
        });
    }

    // =============================================
    // Helper Functions
    // =============================================
    function tampilOverlay(teks) {
        const overlay = document.getElementById('payment-overlay');
        document.getElementById('overlay-text').textContent = teks;
        overlay.style.display = 'flex';
    }

    function sembunyiOverlay() {
        document.getElementById('payment-overlay').style.display = 'none';
    }

    function tampilToast(type, pesan) {
        const toast    = document.getElementById('toast-bayar');
        const toastMsg = document.getElementById('toast-pesan');

        let bgColor = '';
        switch(type) {
            case 'success': bgColor = 'bg-success'; break;
            case 'danger': bgColor = 'bg-danger'; break;
            case 'warning': bgColor = 'bg-warning text-dark'; break;
            default: bgColor = 'bg-info';
        }
        
        toast.className = 'toast align-items-center border-0 ' + bgColor;
        toastMsg.textContent = pesan;

        const bsToast = new bootstrap.Toast(toast, { delay: 4000 });
        bsToast.show();
    }
    </script>
</main>