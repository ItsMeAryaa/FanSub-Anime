<div class="container-fluid py-4">
  <?php Flasher::flash(); ?>

  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Fansub</h2>

    <button
      class="btn btn-outline-warning tombolTambahData"
      data-bs-toggle="modal"
      data-bs-target="#modalFansub">
      <i class="bi bi-plus-circle"></i>
      Tambah Fansub
    </button>
  </div>

  <div class="table-responsive">
    <table class="table table-hover align-middle">
      <thead>
        <tr>
          <th width="80">No</th>

          <th>Logo</th>

          <th>Nama Fansub</th>

          <th>Website</th>

          <th class="text-center">Slug</th>

          <th width="180" class="text-center">Aksi</th>
        </tr>
      </thead>

      <tbody>
        <?php
        $no = $data['nomorAwal'];
        foreach ($data['fansub'] as $fansub):
        ?>
          <tr>
            <td>
              <?= $no++; ?>
            </td>

            <td class="text-center">
              <img
                src="<?= BASEURL; ?>/images/fansub/<?= $fansub['logo']; ?>"
                class="rounded"
                width="60"
                height="60"
                style="object-fit: cover;">
            </td>

            <td>
              <?= $fansub['nama_fansub']; ?>
            </td>

            <td>
              <?= $fansub['website']; ?>
            </td>

            <td class="text-center">
              <span class="badge bg-secondary">
                <?= $fansub['slug']; ?>
              </span>
            </td>

            <td class="text-center">
              <button
                class="btn btn-outline-primary btn-sm tombolUbahData"
                data-id="<?= $fansub['id_fansub']; ?>"
                data-bs-toggle="modal"
                data-bs-target="#modalFansub">
                <i class="bi bi-pencil-square"></i>
              </button>

              <a
                href="<?= BASEURL; ?>/adminFansub/hapus/<?= $fansub['id_fansub']; ?>"
                class="btn btn-outline-danger btn-sm tombolHapus"
                data-nama="<?= $fansub['nama_fansub']; ?>">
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
              href="<?= BASEURL; ?>/adminFansub?page=<?= $current - 1 ?>">
              <i class="bi bi-chevron-left"></i>
            </a>
          </li>
        <?php endif; ?>

        <!-- Halaman pertama -->
        <?php if ($current > 3): ?>
          <li class="page-item">
            <a class="page-link"
              href="<?= BASEURL; ?>/adminFansub?page=1">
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
              href="<?= BASEURL; ?>/adminFansub?page=<?= $i ?>">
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
              href="<?= BASEURL; ?>/adminFansub?page=<?= $total ?>">
              <?= $total ?>
            </a>
          </li>
        <?php endif; ?>

        <!-- Next -->
        <?php if ($current < $total): ?>
          <li class="page-item">
            <a class="page-link"
              href="<?= BASEURL; ?>/adminFansub?page=<?= $current + 1 ?>">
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
  id="modalFansub"
  tabindex="-1"
  aria-labelledby="modalLabel"
  aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalLabel">
          Tambah Fansub
        </h5>

        <button
          class="btn-close"
          data-bs-dismiss="modal">
        </button>
      </div>

      <form
        action="<?= BASEURL; ?>/adminFansub/tambah"
        method="POST"
        enctype="multipart/form-data"
        id="formFansub">
        <div class="modal-body">
          <input
            type="hidden"
            name="id_fansub"
            id="id_fansub">

          <div class="mb-3">
            <label class="form-label">
              Nama Fansub
            </label>

            <input
              type="text"
              name="nama_fansub"
              id="nama_fansub"
              class="form-control"
              placeholder="Masukkan nama fansub..."
              foc
              required>
          </div>

          <div class="mb-3">
            <label class="form-label">
              Website
            </label>

            <input
              type="text"
              name="website"
              id="website"
              class="form-control"
              placeholder="Masukkan website..."
              foc
              required>
          </div>

          <input
            type="hidden"
            name="logo_lama"
            id="logo_lama">

          <div class="mb-3">
            <label class="form-label">
              Logo
            </label>

            <input
              type="file"
              id="logo"
              name="logo"
              class="form-control"
              accept=".jpg,.jpeg,.png,.webp">
          </div>

          <div class="text-center mb-3">
            <img
              id="previewLogo"
              src="<?= BASEURL; ?>/images/fansub/default.png"
              class="img-thumbnail">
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