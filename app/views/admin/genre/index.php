<div class="container-fluid py-4">
  <?php Flasher::flash(); ?>

  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Genre</h2>

    <button
      class="btn btn-outline-warning tombolTambahData"
      data-bs-toggle="modal"
      data-bs-target="#modalGenre">
      <i class="bi bi-plus-circle"></i>
      Tambah Genre
    </button>
  </div>

  <div class="table-responsive">
    <form
      method="GET"
      class="mb-4">
      <div class="input-group">
        <input
          type="text"
          name="keyword"
          class="form-control"
          placeholder="Cari genre..."
          value="<?= $data['keyword']; ?>">

        <button
          class="btn btn-outline-warning">
          <i class="bi bi-search"></i>

        </button>
      </div>
    </form>

    <table class="table table-hover align-middle">
      <thead>
        <tr>
          <th width="80">No</th>

          <th>Nama Genre</th>

          <th class="text-center">Slug</th>

          <th width="180" class="text-center">Aksi</th>
        </tr>
      </thead>

      <tbody>
        <?php
        $no = $data['nomorAwal'];
        foreach ($data['genre'] as $genre):
        ?>
          <tr>
            <td>
              <?= $no++; ?>
            </td>

            <td>
              <?= $genre['nama_genre']; ?>
            </td>

            <td class="text-center">
              <span class="badge bg-secondary">
                <?= $genre['slug']; ?>
              </span>
            </td>

            <td class="text-center">
              <button
                class="btn btn-outline-primary btn-sm tombolUbahData"
                data-id="<?= $genre['id_genre']; ?>"
                data-bs-toggle="modal"
                data-bs-target="#modalGenre">
                <i class="bi bi-pencil-square"></i>
              </button>

              <a
                href="<?= BASEURL; ?>/adminGenre/hapus/<?= $genre['id_genre']; ?>"
                class="btn btn-outline-danger btn-sm tombolHapus"
                data-nama="<?= $genre['nama_genre']; ?>">
                <i class="bi bi-trash"></i>
              </a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <nav class="mt-4">
      <ul class="pagination justify-content-center">
        <?php
        $current = $data['halamanAktif'];
        $total = $data['jumlahHalaman'];
        ?>

        <!-- Previous -->
        <?php if ($current > 1): ?>
          <li class="page-item">
            <a class="page-link"
              href="<?= BASEURL; ?>/adminGenre?page=<?= $current - 1 ?>&keyword=<?= urlencode($data['keyword']); ?>">
              <i class="bi bi-chevron-left"></i>
            </a>
          </li>
        <?php endif; ?>

        <!-- Halaman pertama -->
        <?php if ($current > 3): ?>
          <li class="page-item">
            <a class="page-link"
              href="<?= BASEURL; ?>/adminGenre?page=1&keyword=<?= urlencode($data['keyword']); ?>">
              1
            </a>
          </li>

          <?php if ($current > 4): ?>
            <li class="page-item disabled">
              <span class="page-link">...</span>
            </li>
          <?php endif; ?>
        <?php endif; ?>

        <!-- Nomor sekitar halaman aktif -->
        <?php
        $start = max(1, $current - 2);
        $end = min($total, $current + 2);

        for ($i = $start; $i <= $end; $i++):
        ?>
          <li class="page-item <?= ($i == $current) ? 'active' : ''; ?>">
            <a class="page-link"
              href="<?= BASEURL; ?>/adminGenre?page=<?= $i ?>&keyword=<?= urlencode($data['keyword']); ?>">
              <?= $i ?>
            </a>
          </li>
        <?php endfor; ?>

        <!-- Halaman terakhir -->
        <?php if ($current < $total - 2): ?>
          <?php if ($current < $total - 3): ?>
            <li class="page-item disabled">
              <span class="page-link">...</span>
            </li>
          <?php endif; ?>

          <li class="page-item">
            <a class="page-link"
              href="<?= BASEURL; ?>/adminGenre?page=<?= $total ?>&keyword=<?= urlencode($data['keyword']); ?>">
              <?= $total ?>
            </a>
          </li>
        <?php endif; ?>

        <!-- Next -->
        <?php if ($current < $total): ?>
          <li class="page-item">
            <a class="page-link"
              href="<?= BASEURL; ?>/adminGenre?page=<?= $current + 1 ?>&keyword=<?= urlencode($data['keyword']); ?>">
              <i class="bi bi-chevron-right"></i>
            </a>
          </li>
        <?php endif; ?>
      </ul>
    </nav>
  </div>
</div>

<!-- Modal Tambah Genre -->
<div
  class="modal fade"
  id="modalGenre"
  tabindex="-1"
  aria-labelledby="modalLabel"
  aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalLabel">
          Tambah Genre
        </h5>

        <button
          class="btn-close"
          data-bs-dismiss="modal">
        </button>
      </div>

      <form action="<?= BASEURL; ?>/adminGenre/tambah" method="POST" id="formGenre">
        <div class="modal-body">
          <input
            type="hidden"
            name="id_genre"
            id="id_genre">

          <div class="mb-3">
            <label class="form-label">
              Nama Genre
            </label>

            <input
              type="text"
              name="nama_genre"
              id="nama_genre"
              class="form-control"
              placeholder="Masukkan nama genre..."
              foc
              required>
          </div>
        </div>

        <div class="modal-footer">
          <button
            type="button"
            class="btn btn-outline-secondary"
            data-bs-dismiss="modal">
            Batal
          </button>

          <button
            type="submit"
            class="btn btn-outline-warning">
            Simpan
          </button>
        </div>
      </form>
    </div>
  </div>
</div>