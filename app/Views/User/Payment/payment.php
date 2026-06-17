<main id="main" class="main">

  <div class="pagetitle">
    <h1>Pembayaran</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item">
            <a href="<?= base_url('user/dashboard') ?>">Dashboard</a>
        </li>
        <li class="breadcrumb-item active">Pembayaran</li>
      </ol>
    </nav>
  </div>

  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card shadow border-0 rounded-3">
        <div class="card-body p-4">

          <!-- Header -->
          <div class="text-center mb-4">
            <div class="mb-2">
              <?php if ($jenis_bayar === 'sewa'): ?>
                <i class="bi bi-book fs-1 text-primary"></i>
              <?php else: ?>
                <i class="bi bi-exclamation-triangle fs-1 text-danger"></i>
              <?php endif; ?>
            </div>
            <h4 class="fw-bold">
              <?= $jenis_bayar === 'sewa' 
                  ? 'Pembayaran Sewa Buku' 
                  : 'Pembayaran Denda'; ?>
            </h4>
            <p class="text-muted small">
              Selesaikan pembayaran Anda dengan aman via Midtrans
            </p>
          </div>

          <!-- Detail Transaksi -->
          <div class="bg-light rounded p-3 mb-4">
            <table class="table table-borderless mb-0 small">
              <tr>
                <td class="text-muted" width="40%">Judul Buku</td>
                <td width="5%">:</td>
                <td><strong><?= esc($detail_peminjaman['judul_buku']); ?></strong></td>
              </tr>
              <tr>
                <td class="text-muted">Nama Anggota</td>
                <td>:</td>
                <td><?= esc($detail_peminjaman['nama_anggota']); ?></td>
              </tr>
              <?php if ($jenis_bayar === 'denda' && $hari_telat > 0): ?>
              <tr>
                <td class="text-muted">Terlambat</td>
                <td>:</td>
                <td>
                  <span class="badge bg-danger">
                    <?= $hari_telat; ?> Hari
                  </span>
                </td>
              </tr>
              <?php endif; ?>
              <tr class="border-top">
                <td class="text-muted fw-bold">Total Bayar</td>
                <td>:</td>
                <td>
                  <span class="fw-bold text-success fs-5">
                    Rp <?= number_format($jumlah_bayar, 0, ',', '.'); ?>
                  </span>
                </td>
              </tr>
            </table>
          </div>

          <!-- Status area (muncul setelah bayar) -->
          <div id="status-area" style="display:none;" class="mb-3"></div>

          <!-- Tombol -->
          <div class="d-grid gap-2">
            <button id="btn-bayar" 
                    class="btn btn-primary btn-lg fw-bold"
                    data-id-peminjaman="<?= $detail_peminjaman['id_peminjaman']; ?>"
                    data-jenis-bayar="<?= $jenis_bayar; ?>"
                    data-jumlah-bayar="<?= $jumlah_bayar; ?>">
              <i class="bi bi-wallet2 me-2"></i> Bayar Sekarang
            </button>
            <a href="<?= base_url('user/detail-peminjaman/' 
                        . $detail_peminjaman['id_peminjaman']); ?>" 
               class="btn btn-outline-secondary" id="btn-kembali">
              Kembali
            </a>
          </div>

        </div>
      </div>
    </div>
  </div>

</main>

<!-- Midtrans Snap.js Sandbox -->
<script src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="<?= $client_key; ?>"></script>

<script>
document.getElementById('btn-bayar').addEventListener('click', function () {

    const btn          = this;
    const idPeminjaman = btn.getAttribute('data-id-peminjaman');
    const jenisBayar   = btn.getAttribute('data-jenis-bayar');
    const jumlahBayar  = btn.getAttribute('data-jumlah-bayar');
    const statusArea   = document.getElementById('status-area');
    const csrfToken    = '<?= csrf_hash(); ?>';
    const csrfName     = '<?= csrf_token(); ?>';

    // Disable tombol, tampilkan loading
    btn.disabled = true;
    btn.innerHTML = `<span class="spinner-border spinner-border-sm me-2"></span> 
                     Memuat pembayaran...`;

    // Step 1: Minta snap token ke server kita via AJAX
    fetch('<?= base_url('payment/get-token'); ?>', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: new URLSearchParams({
            [csrfName]    : csrfToken,
            id_peminjaman : idPeminjaman,
            jenis_bayar   : jenisBayar,
            jumlah_bayar  : jumlahBayar,
        })
    })
    .then(res => res.json())
    .then(function (data) {

        if (data.status !== 'success') {
            tampilStatus('danger', 'Gagal memuat pembayaran: ' + data.message);
            resetBtn(btn);
            return;
        }

        const snapToken = data.snap_token;
        const orderId   = data.order_id;

        // Reset tombol dulu
        resetBtn(btn);

        // Step 2: Tampilkan popup Midtrans Snap
        window.snap.pay(snapToken, {

            onSuccess: function (result) {
                // Pembayaran berhasil
                tampilStatus('success', 
                    '<i class="bi bi-check-circle me-2"></i>' +
                    'Pembayaran berhasil! Mengupdate status...');

                // Step 3: Cek dan update status ke server
                cekStatusPembayaran(orderId, idPeminjaman, 'success');
            },

            onPending: function (result) {
                // Menunggu pembayaran (transfer bank, dll)
                tampilStatus('warning',
                    '<i class="bi bi-clock me-2"></i>' +
                    'Pembayaran pending. Silakan selesaikan pembayaran Anda. ' +
                    '<br><a href="javascript:void(0)" ' +
                    'onclick="cekStatusPembayaran(\'' + orderId + '\',\'' + 
                    idPeminjaman + '\',\'pending\')" ' +
                    'class="btn btn-sm btn-warning mt-2">' +
                    '<i class="bi bi-arrow-clockwise me-1"></i>' +
                    'Cek Status</a>');
            },

            onError: function (result) {
                tampilStatus('danger',
                    '<i class="bi bi-x-circle me-2"></i>' +
                    'Pembayaran gagal. Silakan coba lagi.');
                resetBtn(btn);
            },

            onClose: function () {
                // User tutup popup tanpa bayar
                tampilStatus('info',
                    '<i class="bi bi-info-circle me-2"></i>' +
                    'Popup ditutup. Klik "Bayar Sekarang" untuk mencoba lagi.');
                resetBtn(btn);
            }
        });
    })
    .catch(function (err) {
        tampilStatus('danger', 'Terjadi kesalahan. Silakan coba lagi.');
        resetBtn(btn);
        console.error(err);
    });
});

// =============================================
// Fungsi cek status ke server
// =============================================
function cekStatusPembayaran(orderId, idPeminjaman, statusAwal) {
    const csrfToken = '<?= csrf_hash(); ?>';
    const csrfName  = '<?= csrf_token(); ?>';

    fetch('<?= base_url('payment/cek-status'); ?>', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: new URLSearchParams({
            [csrfName]    : csrfToken,
            order_id      : orderId,
            id_peminjaman : idPeminjaman,
        })
    })
    .then(res => res.json())
    .then(function (data) {
        if (data.status === 'success' && data.status_bayar === 'success') {
            tampilStatus('success',
                '<i class="bi bi-check-circle me-2"></i>' +
                'Pembayaran dikonfirmasi! Mengalihkan...');

            // Redirect ke detail peminjaman setelah 2 detik
            setTimeout(function () {
                window.location.href = '<?= base_url(
                    'user/detail-peminjaman/' 
                    . $detail_peminjaman['id_peminjaman']
                ); ?>';
            }, 2000);

        } else if (data.status_bayar === 'pending') {
            tampilStatus('warning',
                '<i class="bi bi-clock me-2"></i>' +
                'Masih pending. Silakan selesaikan pembayaran dulu.');
        } else {
            tampilStatus('danger',
                '<i class="bi bi-x-circle me-2"></i>' +
                'Status: ' + (data.status_bayar || 'Tidak diketahui'));
        }
    })
    .catch(function (err) {
        console.error(err);
    });
}

// =============================================
// Helper functions
// =============================================
function tampilStatus(type, pesan) {
    const area = document.getElementById('status-area');
    area.style.display = 'block';
    area.innerHTML = `
        <div class="alert alert-${type} mb-0">
            ${pesan}
        </div>`;
}

function resetBtn(btn) {
    btn.disabled = false;
    btn.innerHTML = '<i class="bi bi-wallet2 me-2"></i> Bayar Sekarang';
}
</script>