<div class="container-fluid py-4">
  <?php Flasher::flash(); ?>

  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Data Anime</h2>

    <button
      class="btn btn-outline-warning tombolTambahAnime"
      data-bs-toggle="modal"
      data-bs-target="#modalAnime">
      <i class="bi bi-plus-circle"></i>
      Tambah Anime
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
          placeholder="Cari anime..."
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
          <th width="70">No</th>

          <th width="90">Cover</th>

          <th>Judul</th>

          <th>Fansub</th>

          <th>Genre</th>

          <th>Tipe</th>

          <th width="140" class="text-center">
            Aksi
          </th>
        </tr>
      </thead>

      <tbody>
        <?php
        $no = ($data['halamanAktif'] - 1) * 6 + 1;
        foreach ($data['anime'] as $anime):
        ?>
          <tr>
            <td><?= $no++; ?></td>

            <td>
              <img
                src="<?= BASEURL; ?>/images/cover/<?= $anime['cover']; ?>"
                width="55"
                class="rounded shadow-sm">
            </td>

            <td>
              <strong>
                <?= $anime['judul']; ?>
              </strong>
            </td>

            <td>
              <?= $anime['nama_fansub']; ?>
            </td>

            <td>
              <?= $anime['genre']; ?>
            </td>

            <td>
              <?= $anime['tipe']; ?>
            </td>

            <td class="text-center">
              <button
                class="btn btn-outline-primary btn-sm tombolUbahAnime"
                data-id="<?= $anime['id_anime']; ?>"
                data-bs-toggle="modal"
                data-bs-target="#modalAnime">
                <i class="bi bi-pencil-square"></i>
              </button>

              <a
                href="<?= BASEURL; ?>/adminAnime/hapus/<?= $anime['id_anime']; ?>"
                class="btn btn-outline-danger btn-sm tombolHapus"
                data-nama="<?= $anime['judul']; ?>">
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
              href="<?= BASEURL; ?>/adminAnime?page=<?= $current - 1 ?>&keyword=<?= urlencode($data['keyword']); ?>">
              <i class="bi bi-chevron-left"></i>
            </a>
          </li>
        <?php endif; ?>

        <!-- Halaman pertama -->
        <?php if ($current > 3): ?>
          <li class="page-item">
            <a class="page-link"
              href="<?= BASEURL; ?>/adminAnime?page=1&keyword=<?= urlencode($data['keyword']); ?>">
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
              href="<?= BASEURL; ?>/adminAnime?page=<?= $i ?>&keyword=<?= urlencode($data['keyword']); ?>">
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
              href="<?= BASEURL; ?>/adminAnime?page=<?= $total ?>&keyword=<?= urlencode($data['keyword']); ?>">
              <?= $total ?>
            </a>
          </li>
        <?php endif; ?>

        <!-- Next -->
        <?php if ($current < $total): ?>
          <li class="page-item">
            <a class="page-link"
              href="<?= BASEURL; ?>/adminAnime?page=<?= $current + 1 ?>&keyword=<?= urlencode($data['keyword']); ?>">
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
  id="modalAnime"
  tabindex="-1"
  aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalAnimeLabel">
          Tambah Anime
        </h5>

        <button
          class="btn-close"
          data-bs-dismiss="modal">
        </button>
      </div>

      <form
        action="<?= BASEURL; ?>/AdminAnime/tambah"
        method="POST"
        enctype="multipart/form-data"
        id="formAnime">
        <div class="modal-body">

          <input
            type="hidden"
            id="id_anime"
            name="id_anime">

          <input
            type="hidden"
            id="cover_lama"
            name="cover_lama">

          <div class="row">
            <!-- KIRI -->
            <div class="col-lg-8">
              <div class="mb-3">
                <label class="form-label">
                  Judul Anime
                </label>

                <input
                  type="text"
                  name="judul"
                  id="judul"
                  class="form-control"
                  required>
              </div>

              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="form-label">
                    Fansub
                  </label>

                  <select
                    name="id_fansub"
                    id="id_fansub"
                    class="form-select"
                    required>
                    <option value="">
                      -- Pilih Fansub --
                    </option>

                    <?php foreach ($data['fansub'] as $fansub): ?>
                      <option value="<?= $fansub['id_fansub']; ?>">
                        <?= $fansub['nama_fansub']; ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                </div>

                <div class="col-md-6 mb-3">
                  <label class="form-label">
                    Status
                  </label>

                  <select
                    name="status"
                    id="status"
                    class="form-select">
                    <option>Ongoing</option>
                    <option>Completed</option>
                    <option>Hiatus</option>
                  </select>
                </div>
              </div>

              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="form-label">
                    Season
                  </label>

                  <select
                    name="season"
                    id="season"
                    class="form-select">
                    <option>Winter</option>
                    <option>Spring</option>
                    <option>Summer</option>
                    <option>Fall</option>
                  </select>
                </div>

                <div class="col-md-6 mb-3">
                  <label class="form-label">
                    Tahun
                  </label>

                  <input
                    type="number"
                    id="tahun"
                    name="tahun"
                    class="form-control">
                </div>
              </div>

              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="form-label">
                    Studio
                  </label>

                  <input
                    type="text"
                    id="studio"
                    name="studio"
                    class="form-control">
                </div>

                <div class="col-md-3 mb-3">
                  <label class="form-label">
                    Episode
                  </label>

                  <input
                    type="number"
                    id="episode"
                    name="episode"
                    class="form-control">
                </div>

                <div class="col-md-3 mb-3">
                  <label class="form-label">
                    Rating
                  </label>

                  <input
                    type="number"
                    step="0.1"
                    id="rating"
                    name="rating"
                    class="form-control">
                </div>
              </div>

              <div class="row">
                <div class="col-md-3 mb-3">
                  <label class="form-label">
                    Durasi
                  </label>

                  <input
                    type="text"
                    id="durasi"
                    name="durasi"
                    class="form-control">
                </div>

                <div class="col-md-9 mb-3">
                  <label class="form-label">
                    Tipe
                  </label>

                  <select
                    name="tipe"
                    id="tipe"
                    class="form-select"
                    required>
                    <option value="">Pilih Tipe</option>

                    <option value="TV">TV</option>

                    <option value="Movie">Movie</option>

                    <option value="OVA">OVA</option>

                    <option value="ONA">ONA</option>

                    <option value="Special">Special</option>
                  </select>
                </div>
              </div>
            </div>

            <!-- KANAN -->
            <div class="col-lg-4">
              <label class="form-label">
                Cover
              </label>

              <input
                type="file"
                id="cover"
                name="cover"
                class="form-control"
                accept=".jpg,.jpeg,.png,.webp">

              <div class="text-center mt-3">
                <img
                  id="previewCover"
                  src="<?= BASEURL; ?>/images/cover/default.png"
                  class="img-thumbnail"
                  style="max-height:280px;">
              </div>
            </div>
          </div>
          <hr>

          <div class="mb-3">
            <label class="form-label">
              Genre
            </label>

            <div class="row">
              <?php foreach ($data['genre'] as $genre): ?>
                <div class="col-md-3 mb-2">
                  <div class="form-check">
                    <input
                      class="form-check-input genre-check"
                      type="checkbox"
                      name="genre[]"
                      value="<?= $genre['id_genre']; ?>"
                      id="genre<?= $genre['id_genre']; ?>">

                    <label
                      class="form-check-label"
                      for="genre<?= $genre['id_genre']; ?>">
                      <?= $genre['nama_genre']; ?>
                    </label>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          </div>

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