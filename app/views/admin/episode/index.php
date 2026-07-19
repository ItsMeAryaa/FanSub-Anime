<div class="container-fluid py-4">
  <?php Flasher::flash(); ?>

  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Data Episode</h2>

    <button
      class="btn btn-outline-warning tombolTambahEpisode"
      data-bs-toggle="modal"
      data-bs-target="#modalEpisode">
      <i class="bi bi-plus-circle"></i>
      Tambah Episode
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
          placeholder="Cari episode..."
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
          <th width="90">Thumbnail</th>
          <th>Anime</th>
          <th>No Episode</th>
          <th>Judul Episode</th>
          <th>Tanggal Rilis</th>
          <th>Durasi</th>
          <th width="140" class="text-center">
            Aksi
          </th>
        </tr>
      </thead>

      <tbody>
        <?php
        $no = 1;
        foreach ($data['episode'] as $episode):
        ?>
          <tr>
            <td>
              <img
                src="<?= BASEURL; ?>/images/thumbnail/<?= $episode['thumbnail']; ?>"
                width="80">
            </td>

            <td><?= $episode['judul']; ?></td>

            <td><?= $episode['nomor_episode']; ?></td>

            <td><?= $episode['judul_episode']; ?></td>

            <td><?= $episode['tanggal_rilis']; ?></td>

            <td><?= $episode['durasi']; ?></td>

            <td>
              <button
                class="btn btn-outline-primary btn-sm tombolUbahEpisode"
                data-id="<?= $episode['id_episode']; ?>"
                data-bs-toggle="modal"
                data-bs-target="#modalEpisode">
                <i class="bi bi-pencil-square"></i>
              </button>

              <a
                href="<?= BASEURL; ?>/adminEpisode/hapus/<?= $episode['id_episode']; ?>"
                class="btn btn-outline-danger btn-sm tombolHapus"
                data-nama="<?= $episode['judul_episode']; ?>">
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
              href="<?= BASEURL; ?>/adminEpisode?page=<?= $current - 1 ?>&keyword=<?= urlencode($data['keyword']); ?>">
              <i class="bi bi-chevron-left"></i>
            </a>
          </li>
        <?php endif; ?>

        <!-- Halaman pertama -->
        <?php if ($current > 3): ?>
          <li class="page-item">
            <a class="page-link"
              href="<?= BASEURL; ?>/adminEpisode?page=1&keyword=<?= urlencode($data['keyword']); ?>">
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
              href="<?= BASEURL; ?>/adminEpisode?page=<?= $i ?>&keyword=<?= urlencode($data['keyword']); ?>">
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
              href="<?= BASEURL; ?>/adminEpisode?page=<?= $total ?>&keyword=<?= urlencode($data['keyword']); ?>">
              <?= $total ?>
            </a>
          </li>
        <?php endif; ?>

        <!-- Next -->
        <?php if ($current < $total): ?>
          <li class="page-item">
            <a class="page-link"
              href="<?= BASEURL; ?>/adminEpisode?page=<?= $current + 1 ?>&keyword=<?= urlencode($data['keyword']); ?>">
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
  id="modalEpisode"
  tabindex="-1"
  aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalEpisodeLabel">
          Tambah Episode
        </h5>

        <button
          class="btn-close"
          data-bs-dismiss="modal">
        </button>
      </div>

      <form
        action="<?= BASEURL; ?>/AdminEpisode/tambah"
        method="POST"
        enctype="multipart/form-data"
        id="formEpisode">
        <div class="modal-body">
          <input
            type="hidden"
            id="id_episode"
            name="id_episode">

          <input
            type="hidden"
            id="thumbnail_lama"
            name="thumbnail_lama">

          <div class="row">
            <!-- KIRI -->
            <div class="col-lg-8">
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
                    -- Pilih Anime --
                  </option>

                  <?php foreach ($data['animeOption'] as $anime): ?>
                    <option value="<?= $anime['id_anime']; ?>">
                      <?= $anime['judul']; ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="row">

                <div class="col-md-6 mb-3">
                  <label class="form-label">
                    Nomor Episode
                  </label>
                  <input
                    type="text"
                    id="nomor_episode"
                    name="nomor_episode"
                    class="form-control"
                    required>
                </div>

                <div class="col-md-6 mb-3">
                  <label class="form-label">
                    Judul Episode
                  </label>

                  <input
                    type="text"
                    id="judul_episode"
                    name="judul_episode"
                    class="form-control">
                </div>
              </div>

              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="form-label">
                    Tanggal Rilis
                  </label>

                  <input
                    type="date"
                    id="tanggal_rilis"
                    name="tanggal_rilis"
                    class="form-control">
                </div>

                <div class="col-md-6 mb-3">
                  <label class="form-label">
                    Durasi
                  </label>

                  <input
                    type="text"
                    id="durasi"
                    name="durasi"
                    class="form-control"
                    placeholder="24 Menit">
                </div>
              </div>
            </div>

            <!-- KANAN -->
            <div class="col-lg-4">
              <label class="form-label">
                Thumbnail
              </label>

              <input
                type="file"
                id="thumbnail"
                name="thumbnail"
                class="form-control"
                accept=".jpg,.jpeg,.png,.webp">

              <div class="text-center mt-3">
                <img
                  id="previewThumbnail"
                  src="<?= BASEURL; ?>/images/thumbnail/default.png"
                  class="img-thumbnail"
                  style="max-height:280px;">
              </div>
            </div>
          </div>
          <hr>

          <div class="mb-3">
            <label class="form-label">
              Sinopsis
            </label>

            <textarea
              id="sinopsis"
              name="sinopsis"
              rows="5"
              class="form-control"></textarea>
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