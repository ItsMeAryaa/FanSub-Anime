<div class="container-fluid py-4">
  <?php Flasher::flash(); ?>

  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Data Pengumuman</h2>

    <button
      class="btn btn-outline-warning tombolTambahPengumuman"
      data-bs-toggle="modal"
      data-bs-target="#modalPengumuman">
      <i class="bi bi-plus-circle"></i>
      Tambah Pengumuman
    </button>
  </div>

  <form
    method="GET"
    class="mb-4">
    <div class="input-group">
      <input
        type="text"
        name="keyword"
        class="form-control"
        placeholder="Cari pengumuman..."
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

          <th width="120">Gambar</th>

          <th>Judul</th>

          <th width="120">Status</th>

          <th width="170">Tanggal</th>

          <th width="140" class="text-center">
            Aksi
          </th>
        </tr>
      </thead>

      <tbody>
        <?php
        $no = $data['nomorAwal'];
        foreach ($data['pengumuman'] as $row):
        ?>
          <tr>
            <td><?= $no++; ?></td>

            <td>
              <img
                src="<?= BASEURL; ?>/images/pengumuman/<?= $row['gambar']; ?>"
                width="100"
                class="rounded shadow">
            </td>

            <td>
              <strong><?= $row['judul']; ?></strong>
            </td>

            <td>
              <?php if ($row['status'] == 'Publish'): ?>
                <span class="badge bg-success">
                  Publish
                </span>
              <?php else: ?>
                <span class="badge bg-secondary">
                  Draft
                </span>
              <?php endif; ?>
            </td>

            <td>
              <?= date('d M Y', strtotime($row['created_at'])); ?>
            </td>

            <td class="text-center">
              <button
                class="btn btn-outline-primary btn-sm tombolUbahPengumuman"
                data-id="<?= $row['id_pengumuman']; ?>"
                data-bs-toggle="modal"
                data-bs-target="#modalPengumuman">
                <i class="bi bi-pencil-square"></i>
              </button>

              <a
                href="<?= BASEURL; ?>/adminPengumuman/hapus/<?= $row['id_pengumuman']; ?>"
                class="btn btn-outline-danger btn-sm tombolHapus"
                data-nama="<?= $row['judul']; ?>">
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
              href="<?= BASEURL; ?>/adminPengumuman?page=<?= $current - 1 ?>&keyword=<?= urlencode($data['keyword']); ?>">
              <i class="bi bi-chevron-left"></i>
            </a>
          </li>
        <?php endif; ?>

        <!-- Halaman pertama -->
        <?php if ($current > 3): ?>
          <li class="page-item">
            <a class="page-link"
              href="<?= BASEURL; ?>/adminPengumuman?page=1&keyword=<?= urlencode($data['keyword']); ?>">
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
              href="<?= BASEURL; ?>/adminPengumuman?page=<?= $i ?>&keyword=<?= urlencode($data['keyword']); ?>">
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
              href="<?= BASEURL; ?>/adminPengumuman?page=<?= $total ?>&keyword=<?= urlencode($data['keyword']); ?>">
              <?= $total ?>
            </a>
          </li>
        <?php endif; ?>

        <!-- Next -->
        <?php if ($current < $total): ?>
          <li class="page-item">
            <a class="page-link"
              href="<?= BASEURL; ?>/adminPengumuman?page=<?= $current + 1 ?>&keyword=<?= urlencode($data['keyword']); ?>">
              <i class="bi bi-chevron-right"></i>
            </a>
          </li>
        <?php endif; ?>
      </ul>
    </nav>
  </div>
</div>

<div
  class="modal fade"
  id="modalPengumuman"
  tabindex="-1"
  aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5
          class="modal-title"
          id="modalPengumumanLabel">
          Tambah Pengumuman
        </h5>

        <button
          class="btn-close"
          data-bs-dismiss="modal">
        </button>
      </div>

      <form
        id="formPengumuman"
        action="<?= BASEURL; ?>/AdminPengumuman/tambah"
        method="POST"
        enctype="multipart/form-data">
        <div class="modal-body">
          <input
            type="hidden"
            id="id_pengumuman"
            name="id_pengumuman">

          <input
            type="hidden"
            id="gambar_lama"
            name="gambar_lama">

          <div class="row">
            <div class="col-lg-8">
              <div class="mb-3">
                <label class="form-label">
                  Judul
                </label>

                <input
                  type="text"
                  class="form-control"
                  id="judul"
                  name="judul"
                  required>
              </div>

              <div class="mb-3">
                <label class="form-label">
                  Status
                </label>

                <select
                  class="form-select"
                  id="status"
                  name="status">
                  <option>Publish</option>

                  <option>Draft</option>
                </select>
              </div>
            </div>

            <div class="col-lg-4">
              <label class="form-label">
                Gambar
              </label>

              <input
                type="file"
                class="form-control"
                id="gambar"
                name="gambar"
                accept=".jpg,.jpeg,.png,.webp">

              <div class="text-center mt-3">
                <img
                  id="previewPengumuman"
                  src="<?= BASEURL; ?>/images/pengumuman/default.png"
                  class="img-thumbnail"
                  style="max-height:250px;">
              </div>
            </div>
          </div>

          <div class="mb-3 mt-4">
            <label class="form-label">
              Isi Pengumuman
            </label>

            <textarea
              id="isi"
              name="isi"
              rows="8"
              class="form-control"
              required></textarea>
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