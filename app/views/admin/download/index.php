<div class="container-fluid py-4">
  <?php Flasher::flash(); ?>

  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Data Download</h2>

    <button
      class="btn btn-outline-warning tombolTambahDownload"
      data-bs-toggle="modal"
      data-bs-target="#modalDownload">
      <i class="bi bi-plus-circle"></i>
      Tambah Download
    </button>
  </div>

  <form method="GET" class="mb-4">
    <div class="input-group">
      <input
        type="text"
        name="keyword"
        class="form-control"
        placeholder="Cari download..."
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
        <th width="60">No</th>

        <th>Anime</th>

        <th width="100">Episode</th>

        <th width="90">Resolusi</th>

        <th width="130">Server</th>

        <th>Link</th>

        <th width="100">Ukuran</th>

        <th width="120" class="text-center">
          Aksi
        </th>
      </tr>
    </thead>

    <tbody>
      <?php
      $no = $data['nomorAwal'];
      foreach ($data['download'] as $download):
      ?>
        <tr>
          <td><?= $no++; ?></td>

          <td><?= $download['judul']; ?></td>

          <td>
            Episode <?= $download['nomor_episode']; ?>
          </td>

          <td>
            <span class="badge bg-warning text-dark">
              <?= $download['resolusi']; ?>
            </span>
          </td>

          <td><?= $download['server']; ?></td>

          <td>
            <a
              href="<?= $download['link_download']; ?>"
              target="_blank">
              Link Download
            </a>
          </td>

          <td><?= $download['ukuran']; ?></td>

          <td class="text-center">
            <button
              class="btn btn-outline-primary btn-sm tombolUbahDownload"
              data-id="<?= $download['id_download']; ?>"
              data-bs-toggle="modal"
              data-bs-target="#modalDownload">
              <i class="bi bi-pencil-square"></i>
            </button>

            <a
              href="<?= BASEURL; ?>/adminDownload/hapus/<?= $download['id_download']; ?>"
              class="btn btn-outline-danger btn-sm tombolHapus"
              data-nama="<?= $download['judul']; ?>">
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
            href="<?= BASEURL; ?>/adminDownload?page=<?= $current - 1 ?>&keyword=<?= urlencode($data['keyword']); ?>">
            <i class="bi bi-chevron-left"></i>
          </a>
        </li>
      <?php endif; ?>

      <!-- Halaman pertama -->
      <?php if ($current > 3): ?>
        <li class="page-item">
          <a class="page-link"
            href="<?= BASEURL; ?>/adminDownload?page=1&keyword=<?= urlencode($data['keyword']); ?>">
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
            href="<?= BASEURL; ?>/adminDownload?page=<?= $i ?>&keyword=<?= urlencode($data['keyword']); ?>">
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
            href="<?= BASEURL; ?>/adminDownload?page=<?= $total ?>&keyword=<?= urlencode($data['keyword']); ?>">
            <?= $total ?>
          </a>
        </li>
      <?php endif; ?>

      <!-- Next -->
      <?php if ($current < $total): ?>
        <li class="page-item">
          <a class="page-link"
            href="<?= BASEURL; ?>/adminDownload?page=<?= $current + 1 ?>&keyword=<?= urlencode($data['keyword']); ?>">
            <i class="bi bi-chevron-right"></i>
          </a>
        </li>
      <?php endif; ?>
    </ul>
  </nav>
</div>

<div
  class="modal fade"
  id="modalDownload"
  tabindex="-1"
  aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5
          class="modal-title"
          id="modalDownloadLabel">
          Tambah Download
        </h5>

        <button
          class="btn-close"
          data-bs-dismiss="modal">
        </button>
      </div>

      <form
        id="formDownload"
        method="POST"
        action="<?= BASEURL; ?>/adminDownload/tambah">
        <div class="modal-body">
          <input
            type="hidden"
            name="id_download"
            id="id_download">

          <div class="mb-3">
            <label>Episode</label>

            <select
              name="id_episode"
              id="id_episode"
              class="form-select"
              required>
              <option value="">Pilih Episode</option>

              <?php foreach ($data['episode'] as $episode): ?>
                <option value="<?= $episode['id_episode']; ?>">
                  <?= $episode['judul_episode']; ?>

                  Episode <?= $episode['nomor_episode']; ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="mb-3">
            <label>Resolusi</label>

            <select
              name="resolusi"
              id="resolusi"
              class="form-select">
              <option>360p</option>
              <option>480p</option>
              <option>720p</option>
              <option>1080p</option>
            </select>
          </div>

          <div class="mb-3">
            <label>Server</label>

            <input
              type="text"
              name="server"
              id="server"
              class="form-control">
          </div>

          <div class="mb-3">
            <label>Link Download</label>

            <input
              type="url"
              name="link_download"
              id="link_download"
              class="form-control">
          </div>

          <div class="mb-3">
            <label>Ukuran</label>

            <input
              type="text"
              name="ukuran"
              id="ukuran"
              class="form-control"
              placeholder="Contoh : 350 MB">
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