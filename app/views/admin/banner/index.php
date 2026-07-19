<div class="container-fluid py-4">
  <?php Flasher::flash(); ?>

  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Data Banner</h2>

    <button
      class="btn btn-outline-warning tombolTambahBanner"
      data-bs-toggle="modal"
      data-bs-target="#modalBanner">
      <i class="bi bi-plus-circle"></i>
      Tambah Banner
    </button>
  </div>

  <form method="GET" class="mb-4">
    <div class="input-group">
      <input
        type="text"
        name="keyword"
        class="form-control"
        placeholder="Cari banner..."
        value="<?= $data['keyword']; ?>">

      <button class="btn btn-outline-warning">
        <i class="bi bi-search"></i>
      </button>
    </div>
  </form>

  <div class="table-responsive">
    <table class="table table-hover align-middle">
      <thead>
        <tr>
          <th width="70">No</th>

          <th width="120">Banner</th>

          <th>Judul Banner</th>

          <th>Anime</th>

          <th width="120">Status</th>

          <th width="80">Urutan</th>

          <th width="160" class="text-center">
            Aksi
          </th>
        </tr>
      </thead>

      <tbody>
        <?php
        $no = ($data['halamanAktif'] - 1) * 6 + 1;
        foreach ($data['banner'] as $banner):
        ?>
          <tr>
            <td><?= $no++; ?></td>

            <td>
              <img
                src="<?= BASEURL; ?>/images/banner/<?= $banner['gambar']; ?>"
                width="120"
                class="rounded shadow-sm">
            </td>

            <td><?= $banner['judul_banner']; ?></td>

            <td><?= $banner['judul']; ?></td>

            <td>
              <?php if ($banner['status'] == "Aktif"): ?>
                <span class="badge bg-success">
                  Aktif
                </span>
              <?php else: ?>
                <span class="badge bg-secondary">
                  Nonaktif
                </span>
              <?php endif; ?>
            </td>

            <td>
              <?= $banner['urutan']; ?>
            </td>

            <td class="text-center">
              <button
                class="btn btn-outline-primary btn-sm tombolUbahBanner"
                data-id="<?= $banner['id_banner']; ?>"
                data-bs-toggle="modal"
                data-bs-target="#modalBanner">
                <i class="bi bi-pencil-square"></i>
              </button>

              <a
                href="<?= BASEURL; ?>/adminBanner/hapus/<?= $banner['id_banner']; ?>"
                class="btn btn-outline-danger btn-sm tombolHapus"
                data-nama="<?= $banner['judul_banner']; ?>">
                <i class="bi bi-trash"></i>
              </a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div
  class="modal fade"
  id="modalBanner"
  tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5
          class="modal-title"
          id="modalBannerLabel">
          Tambah Banner
        </h5>

        <button
          class="btn-close"
          data-bs-dismiss="modal">
        </button>
      </div>

      <form
        id="formBanner"
        method="POST"
        enctype="multipart/form-data"
        action="<?= BASEURL; ?>/AdminBanner/tambah">
        <div class="modal-body">
          <input
            type="hidden"
            name="id_banner"
            id="id_banner">

          <input
            type="hidden"
            name="gambar_lama"
            id="gambar_lama">

          <div class="mb-3">
            <label>Anime</label>

            <select
              class="form-select"
              name="id_anime"
              id="id_anime"
              required>
              <option value="">
                -- Pilih Anime --
              </option>

              <?php foreach ($data['anime'] as $anime): ?>
                <option value="<?= $anime['id_anime']; ?>">
                  <?= $anime['judul']; ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="mb-3">
            <label>Judul Banner</label>

            <input
              type="text"
              class="form-control"
              name="judul_banner"
              id="judul_banner">
          </div>

          <div class="mb-3">
            <label>Gambar Banner</label>

            <input
              type="file"
              id="gambar"
              name="gambar"
              class="form-control">
          </div>

          <div class="text-center">
            <img
              id="previewBanner"
              src="<?= BASEURL; ?>/images/banner/default.png"
              class="img-thumbnail"
              style="max-height:250px;">
          </div>

          <div class="mt-3 mb-3">
            <label>Status</label>

            <select
              class="form-select"
              name="status"
              id="status">
              <option>Aktif</option>

              <option>Nonaktif</option>
            </select>
          </div>

          <div class="mb-3">
            <label>Urutan</label>

            <input
              type="number"
              name="urutan"
              id="urutan"
              class="form-control"
              min="1"
              value="1">
          </div>
        </div>

        <div class="modal-footer">
          <button
            class="btn btn-outline-secondary"
            data-bs-dismiss="modal"
            type="button">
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