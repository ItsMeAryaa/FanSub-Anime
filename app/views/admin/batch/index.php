<div class="container-fluid py-4">
  <?php Flasher::flash(); ?>

  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Data Batch</h2>

    <button
      class="btn btn-outline-warning tombolTambahBatch"
      data-bs-toggle="modal"
      data-bs-target="#modalBatch">
      <i class="bi bi-plus-circle"></i>
      Tambah Batch
    </button>
  </div>

  <form method="GET" class="mb-4">
    <div class="input-group">
      <input
        type="text"
        name="keyword"
        class="form-control"
        placeholder="Cari batch..."
        value="<?= $data['keyword']; ?>">

      <button class="btn btn-outline-warning">
        <i class="bi bi-search"></i>
      </button>
    </div>
  </form>

  <table class="table table-hover align-middle">
    <thead>
      <tr>
        <th width="60">No</th>

        <th width="90">Thumbnail</th>

        <th>Anime</th>

        <th>Judul Batch</th>

        <th width="140">Episode</th>

        <th width="90">Resolusi</th>

        <th width="120">Server</th>

        <th width="100">Ukuran</th>

        <th width="90">Status</th>

        <th width="130" class="text-center">
          Aksi
        </th>
      </tr>
    </thead>

    <tbody>
      <?php
      $no = $data['nomorAwal'];
      foreach ($data['batch'] as $batch):
      ?>
        <tr>
          <td><?= $no++; ?></td>

          <td>
            <img
              src="<?= BASEURL; ?>/images/batch/<?= $batch['thumbnail']; ?>"
              width="70"
              class="rounded shadow-sm">
          </td>

          <td>
            <?= $batch['judul']; ?>
          </td>

          <td>
            <?= $batch['judul_batch']; ?>
          </td>

          <td>
            <?= $batch['rentang_episode']; ?>
          </td>

          <td>
            <span class="badge bg-warning text-dark">
              <?= $batch['resolusi']; ?>
            </span>
          </td>

          <td>
            <?= $batch['server']; ?>
          </td>

          <td>
            <?= $batch['ukuran_file']; ?>
          </td>

          <td>
            <?php if ($batch['status'] == 'Publish'): ?>
              <span class="badge bg-success">
                Publish
              </span>
            <?php else: ?>
              <span class="badge bg-secondary">
                Draft
              </span>
            <?php endif; ?>
          </td>

          <td class="text-center">
            <button
              class="btn btn-outline-primary btn-sm tombolUbahBatch"
              data-id="<?= $batch['id_batch']; ?>"
              data-bs-toggle="modal"
              data-bs-target="#modalBatch">
              <i class="bi bi-pencil-square"></i>
            </button>

            <a
              href="<?= BASEURL; ?>/adminBatch/hapus/<?= $batch['id_batch']; ?>"
              class="btn btn-outline-danger btn-sm tombolHapus"
              data-nama="<?= $batch['judul_batch']; ?>">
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
            href="<?= BASEURL; ?>/adminBatch?page=<?= $current - 1 ?>&keyword=<?= urlencode($data['keyword']); ?>">
            <i class="bi bi-chevron-left"></i>
          </a>
        </li>
      <?php endif; ?>

      <!-- Halaman pertama -->
      <?php if ($current > 3): ?>
        <li class="page-item">
          <a class="page-link"
            href="<?= BASEURL; ?>/adminBatch?page=1&keyword=<?= urlencode($data['keyword']); ?>">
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
            href="<?= BASEURL; ?>/adminBatch?page=<?= $i ?>&keyword=<?= urlencode($data['keyword']); ?>">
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
            href="<?= BASEURL; ?>/adminBatch?page=<?= $total ?>&keyword=<?= urlencode($data['keyword']); ?>">
            <?= $total ?>
          </a>
        </li>
      <?php endif; ?>

      <!-- Next -->
      <?php if ($current < $total): ?>
        <li class="page-item">
          <a class="page-link"
            href="<?= BASEURL; ?>/adminBatch?page=<?= $current + 1 ?>&keyword=<?= urlencode($data['keyword']); ?>">
            <i class="bi bi-chevron-right"></i>
          </a>
        </li>
      <?php endif; ?>
    </ul>
  </nav>
</div>

<div
  class="modal fade"
  id="modalBatch"
  tabindex="-1"
  aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5
          class="modal-title"
          id="modalBatchLabel">
          Tambah Batch
        </h5>

        <button
          class="btn-close"
          data-bs-dismiss="modal">
        </button>
      </div>

      <form
        id="formBatch"
        method="POST"
        enctype="multipart/form-data"
        action="<?= BASEURL; ?>/adminBatch/tambah">
        <div class="modal-body">
          <input
            type="hidden"
            id="id_batch"
            name="id_batch">

          <input
            type="hidden"
            id="thumbnail_lama"
            name="thumbnail_lama">

          <div class="row">
            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label">
                  Anime
                </label>

                <select
                  id="id_anime"
                  name="id_anime"
                  class="form-select"
                  required>
                  <option value="">
                    Pilih Anime
                  </option>

                  <?php foreach ($data['anime'] as $anime): ?>
                    <option value="<?= $anime['id_anime']; ?>">
                      <?= $anime['judul']; ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>

            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label">
                  Judul Batch
                </label>

                <input
                  type="text"
                  id="judul_batch"
                  name="judul_batch"
                  class="form-control"
                  required>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-4">
              <div class="mb-3">
                <label class="form-label">
                  Rentang Episode
                </label>

                <input
                  type="text"
                  id="rentang_episode"
                  name="rentang_episode"
                  class="form-control"
                  placeholder="1-12">
              </div>
            </div>

            <div class="col-md-4">
              <div class="mb-3">
                <label class="form-label">
                  Resolusi
                </label>

                <select
                  id="resolusi"
                  name="resolusi"
                  class="form-select">
                  <option>360p</option>
                  <option>480p</option>
                  <option>720p</option>
                  <option>1080p</option>
                </select>
              </div>
            </div>

            <div class="col-md-4">
              <div class="mb-3">
                <label class="form-label">
                  Status
                </label>

                <select
                  id="status"
                  name="status"
                  class="form-select">
                  <option>Publish</option>
                  <option>Draft</option>
                </select>
              </div>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label">
              Server
            </label>

            <input
              type="text"
              id="server"
              name="server"
              class="form-control">
          </div>

          <div class="mb-3">
            <label class="form-label">
              Link Download
            </label>

            <input
              type="url"
              id="link_download"
              name="link_download"
              class="form-control">
          </div>

          <div class="mb-3">
            <label class="form-label">
              Ukuran File
            </label>

            <input
              type="text"
              id="ukuran_file"
              name="ukuran_file"
              class="form-control"
              placeholder="Contoh : 2.3 GB">
          </div>

          <div class="mb-3">
            <label class="form-label">
              Thumbnail
            </label>

            <input
              type="file"
              id="thumbnail"
              name="thumbnail"
              class="form-control">
          </div>

          <div class="text-center">
            <img
              id="previewThumbnail"
              src="<?= BASEURL; ?>/images/batch/default.png"
              width="220"
              class="rounded shadow">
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