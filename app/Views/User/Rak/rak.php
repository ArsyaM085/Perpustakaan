<main id="main" class="main">

  <div class="pagetitle">
    <h1>Rak</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="dashboard">Dashboard</a></li>
        <li class="breadcrumb-item active">Rak</li>
      </ol>
    </nav>
  </div>

  <div class="row bg-white ms-1 pb-3 rounded border border-1 shadow" style="width: 100%">
    <div class="d-flex justify-content-between align-items-center mb-3 mt-3">
      <h3>Daftar Rak</h3>
    </div>
    <hr>

    <div class="table-responsive">
      <table id="table" class="table table-striped table-bordered">
        <thead>
          <tr>
            <th>#</th>
            <th>Rak</th>
            <th>Info</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $no = 1;
          foreach ($data_rak as $rak) : ?>
            <tr>
              <td><?= $no++; ?></td>
              <td>
                <span 
                  class="rak-nama fw-bold text-primary" 
                  style="cursor: pointer;"
                  data-id="<?= esc($rak['id_rak']); ?>"
                  data-nama="<?= esc($rak['nama_rak']); ?>">
                  <?= esc($rak['nama_rak']); ?>
                </span>
              </td>
              <td>
                <small class="text-muted">
                  <i class="bi bi-hand-index"></i> Klik nama rak untuk melihat buku
                </small>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

</main>

<!-- Modal Daftar Buku di Rak -->
<div class="modal fade" id="modalBukuRak" tabindex="-1" aria-labelledby="modalBukuRakLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalBukuRakLabel">
          Daftar Buku — Rak <span id="namaRakModal" class="text-primary fw-bold"></span>
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">

        <!-- Loading spinner -->
        <div id="loadingBuku" class="text-center py-4">
          <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
          </div>
          <p class="mt-2 text-muted">Memuat data buku...</p>
        </div>

        <!-- Konten buku -->
        <div id="kontenBuku" style="display: none;">
          <div id="listBuku" class="row g-3"></div>
        </div>

        <!-- Jika tidak ada buku -->
        <div id="tidakAdaBuku" style="display: none;" class="text-center py-4">
          <i class="bi bi-inbox fs-1 text-muted"></i>
          <p class="text-muted mt-2">Tidak ada buku di rak ini.</p>
        </div>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

  document.querySelectorAll('.rak-nama').forEach(function (el) {
    el.addEventListener('click', function () {
      const idRak   = this.getAttribute('data-id');
      const namaRak = this.getAttribute('data-nama');

      // Set nama rak di modal header
      document.getElementById('namaRakModal').textContent = namaRak;

      // Reset tampilan
      document.getElementById('loadingBuku').style.display  = 'block';
      document.getElementById('kontenBuku').style.display   = 'none';
      document.getElementById('tidakAdaBuku').style.display = 'none';
      document.getElementById('listBuku').innerHTML = '';

      // Tampilkan modal
      const modal = new bootstrap.Modal(document.getElementById('modalBukuRak'));
      modal.show();

      // Fetch buku dari server
      fetch('<?= base_url('user/get-buku-by-rak/'); ?>' + idRak)
        .then(res => res.json())
        .then(function (response) {
          document.getElementById('loadingBuku').style.display = 'none';

          if (response.status === 'success' && response.data.length > 0) {
            document.getElementById('kontenBuku').style.display = 'block';

            const container = document.getElementById('listBuku');
            response.data.forEach(function (buku) {

              const stokBadge = buku.jumlah_buku > 0
                ? `<span class="badge bg-success">Tersedia (${buku.jumlah_buku})</span>`
                : `<span class="badge bg-danger">Stok Habis</span>`;

              const coverSrc = buku.cover_buku
                ? '/assets/Cover_buku/' + buku.cover_buku
                : '/assets/img/no-cover.png';

              const card = `
                <div class="col-12 col-md-6">
                  <div class="card h-100 shadow-sm border-0">
                    <div class="row g-0">
                      <div class="col-4 d-flex align-items-center justify-content-center bg-light p-2" 
                           style="min-height: 120px;">
                        <img src="${coverSrc}" 
                             alt="${buku.judul_buku}" 
                             class="img-fluid rounded" 
                             style="max-height: 110px; object-fit: cover;"
                             onerror="this.src='/assets/img/no-cover.png'">
                      </div>
                      <div class="col-8">
                        <div class="card-body py-2">
                          <h6 class="card-title mb-1 fw-bold" style="font-size: 0.9rem; line-height: 1.3;">
                            ${buku.judul_buku}
                          </h6>
                          <p class="card-text text-muted mb-2" style="font-size: 0.8rem;">
                            ${buku.pengarang}
                          </p>
                          ${stokBadge}
                        </div>
                      </div>
                    </div>
                  </div>
                </div>`;

              container.insertAdjacentHTML('beforeend', card);
            });

          } else {
            document.getElementById('tidakAdaBuku').style.display = 'block';
          }
        })
        .catch(function (err) {
          document.getElementById('loadingBuku').style.display  = 'none';
          document.getElementById('tidakAdaBuku').style.display = 'block';
          console.error('Error:', err);
        });
    });
  });

});
</script>