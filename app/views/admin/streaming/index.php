<div class="container-fluid py-4">
  <?php Flasher::flash(); ?>

  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Data Streaming</h2>

    <button
      class="btn btn-outline-warning tombolTambahStreaming"
      data-bs-toggle="modal"
      data-bs-target="#modalStreaming">
      <i class="bi bi-plus-circle"></i>
      Tambah Streaming
    </button>
  </div>

  <form method="GET" class="mb-4">
    <div class="input-group">
      <input
        type="text"
        name="keyword"
        class="form-control"
        placeholder="Cari Streaming..."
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

        <th>Anime</th>

        <th width="90">Episode</th>

        <th width="150">Server</th>

        <th>Embed URL</th>

        <th width="70">Urutan</th>

        <th width="90">Status</th>

        <th width="120" class="text-center">
          Aksi
        </th>
      </tr>
    </thead>

    <tbody>
      <?php
      $no = $data['nomorAwal'];
      foreach ($data['streaming'] as $streaming):
      ?>
        <tr>
          <td><?= $no++; ?></td>

          <td><?= $streaming['judul']; ?></td>

          <td>
            Episode <?= $streaming['nomor_episode']; ?>
          </td>

          <td>
            <span class="badge bg-primary">
              <?= $streaming['server']; ?>
            </span>
          </td>

          <td>
            <!-- <small>
              <?= strlen($streaming['embed_url']) > 60
                ? substr($streaming['embed_url'], 0, 60) . '...'
                : $streaming['embed_url']; ?>
            </small> -->
            <a
              href="<?= $streaming['embed_url']; ?>"
              target="_blank">
              Link Streaming
            </a>
          </td>

          <td>
            <?= $streaming['urutan']; ?>
          </td>

          <td>
            <?php if ($streaming['status'] == 'Aktif'): ?>
              <span class="badge bg-success">
                Aktif
              </span>
            <?php else: ?>
              <span class="badge bg-secondary">
                Nonaktif
              </span>
            <?php endif; ?>
          </td>

          <td class="text-center">
            <button
              class="btn btn-outline-primary btn-sm tombolUbahStreaming"
              data-id="<?= $streaming['id_streaming']; ?>"
              data-bs-toggle="modal"
              data-bs-target="#modalStreaming">
              <i class="bi bi-pencil-square"></i>
            </button>

            <a
              href="<?= BASEURL; ?>/adminStreaming/hapus/<?= $streaming['id_streaming']; ?>"
              class="btn btn-outline-danger btn-sm tombolHapus"
              data-nama="<?= $streaming['judul']; ?>">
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
            href="<?= BASEURL; ?>/adminStreaming?page=<?= $current - 1 ?>&keyword=<?= urlencode($data['keyword']); ?>">
            <i class="bi bi-chevron-left"></i>
          </a>
        </li>
      <?php endif; ?>

      <!-- Halaman pertama -->
      <?php if ($current > 3): ?>
        <li class="page-item">
          <a class="page-link"
            href="<?= BASEURL; ?>/adminStreaming?page=1&keyword=<?= urlencode($data['keyword']); ?>">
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
            href="<?= BASEURL; ?>/adminStreaming?page=<?= $i ?>&keyword=<?= urlencode($data['keyword']); ?>">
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
            href="<?= BASEURL; ?>/adminStreaming?page=<?= $total ?>&keyword=<?= urlencode($data['keyword']); ?>">
            <?= $total ?>
          </a>
        </li>
      <?php endif; ?>

      <!-- Next -->
      <?php if ($current < $total): ?>
        <li class="page-item">
          <a class="page-link"
            href="<?= BASEURL; ?>/adminStreaming?page=<?= $current + 1 ?>&keyword=<?= urlencode($data['keyword']); ?>">
            <i class="bi bi-chevron-right"></i>
          </a>
        </li>
      <?php endif; ?>
    </ul>
  </nav>
</div>

<div
  class="modal fade"
  id="modalStreaming"
  tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalStreamingLabel">
          Tambah Streaming
        </h5>

        <button
          class="btn-close"
          data-bs-dismiss="modal">
        </button>
      </div>

      <form
        method="POST"
        id="formStreaming"
        action="<?= BASEURL; ?>/adminStreaming/tambah">
        <div class="modal-body">
          <input
            type="hidden"
            name="id_streaming"
            id="id_streaming">

          <div class="mb-3">
            <label>Episode</label>

            <select
              name="id_episode"
              id="id_episode"
              class="form-select"
              required>
              <option value="">
                Pilih Episode
              </option>

              <?php foreach ($data['episode'] as $episode): ?>
                <option value="<?= $episode['id_episode']; ?>">
                  <?= $episode['judul_episode']; ?>

                  Episode
                  <?= $episode['nomor_episode']; ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="mb-3">
                <label>Server</label>

                <input
                  type="text"
                  name="server"
                  id="server"
                  class="form-control"
                  placeholder="Google Drive">
              </div>
            </div>

            <div class="col-md-6">
              <div class="mb-3">
                <label>Urutan</label>

                <input
                  type="number"
                  name="urutan"
                  id="urutan"
                  value="1"
                  class="form-control">
              </div>
            </div>
          </div>

          <div class="mb-3">
            <label>Embed URL</label>

            <textarea
              name="embed_url"
              id="embed_url"
              rows="4"
              class="form-control"
              placeholder="https://drive.google.com/file/d/xxxxx/preview"></textarea>

            <small class="text-muted">
              Gunakan URL embed (contoh Google Drive Preview atau YouTube Embed).
            </small>
          </div>

          <div class="mb-3">
            <label>Status</label>

            <select
              name="status"
              id="status"
              class="form-select">
              <option value="Aktif">
                Aktif
              </option>

              <option value="Nonaktif">
                Nonaktif
              </option>
            </select>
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