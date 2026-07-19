<?php require '../app/views/templates/breadcrumb.php'; ?>
<section class="page-header">
  <div class="container">
    <h1>Daftar Anime</h1>
    <p>
      Temukan anime favoritmu berdasarkan genre,
      status, dan rating.
    </p>
  </div>
</section>

<section class="container py-4">
  <div class="filter-box">
    <form method="GET">
      <div class="row g-3">
        <div class="col-lg-4">
          <select
            class="form-select"
            name="genre">
            <option value="">
              Semua Genre
            </option>

            <?php foreach ($data['genre'] as $genre) : ?>
              <option
                value="<?= $genre['slug']; ?>"
                <?= ($_GET['genre'] ?? '') == $genre['slug'] ? 'selected' : ''; ?>>
                <?= $genre['nama_genre']; ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-lg-4">
          <select
            class="form-select"
            name="status">
            <option value="">
              Semua Status
            </option>

            <option
              value="Ongoing"
              <?= ($_GET['status'] ?? '') == 'Ongoing' ? 'selected' : ''; ?>>
              Ongoing
            </option>

            <option
              value="Completed"
              <?= ($_GET['status'] ?? '') == 'Completed' ? 'selected' : ''; ?>>
              Completed
            </option>>
          </select>
        </div>

        <div class="col-lg-4">
          <button
            class="btn btn-warning text-white w-100">
            <i class="bi bi-search"></i>
            Cari
          </button>
        </div>
      </div>
    </form>
  </div>
</section>

<section class="container pb-5">
  <div class="row">
    <?php if (!empty($data['anime'])) : ?>
      <?php foreach ($data['anime'] as $anime) : ?>
        <?php require '../app/views/templates/anime_card.php'; ?>
      <?php endforeach; ?>
    <?php else : ?>
      <div class="col-12">
        <div class="alert alert-warning text-center">
          Anime tidak ditemukan.
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>