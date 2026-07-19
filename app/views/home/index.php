<section class="hero-section">
  <div class="container">
    <div id="heroCarousel" class="carousel slide carousel-fade"
      data-bs-ride="carousel"
      data-bs-interval="5000">
      <div class="carousel-indicators">
        <?php foreach ($data['banner'] as $index => $banner) : ?>
          <button
            type="button"
            data-bs-target="#heroCarousel"
            data-bs-slide-to="<?= $index; ?>"
            class="<?= $index == 0 ? 'active' : ''; ?>">
          </button>
        <?php endforeach; ?>
      </div>

      <!-- Banner -->
      <div class="carousel-inner">
        <?php foreach ($data['banner'] as $index => $banner) : ?>
          <div class="carousel-item <?= $index == 0 ? 'active' : ''; ?>">
            <div class="hero-banner"
              style="--banner:url('<?= BASEURL; ?>/images/banner/<?= $banner['gambar']; ?>');">
              <div class="row align-items-center">
                <div class="col-lg-6">
                  <span class="badge bg-warning text-dark mb-3">
                    <?= $banner['tipe']; ?>
                  </span>

                  <h1 class="hero-title">
                    <?= $banner['judul']; ?>
                  </h1>

                  <p class="hero-description">
                    <?= mb_strimwidth(strip_tags($banner['judul_banner']), 0, 180, '...'); ?>
                  </p>

                  <a href="<?= BASEURL; ?>/episode/detail/<?= $banner['episode_slug']; ?>"
                    class="btn btn-warning text-white me-2">
                    <i class="bi bi-play-fill"></i>
                    Tonton
                  </a>

                  <a
                    href="<?= BASEURL; ?>/anime/detail/<?= $banner['slug']; ?>"
                    class="btn btn-outline-light">
                    Detail
                  </a>
                </div>

                <div class="col-lg-6 text-center">
                  <img
                    src="<?= BASEURL; ?>/images/banner/<?= $banner['gambar']; ?>"
                    class="img-fluid hero-image"
                    alt="<?= $banner['judul']; ?>">
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <!-- Arrow -->
      <button
        class="carousel-control-prev"
        type="button"
        data-bs-target="#heroCarousel"
        data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
      </button>

      <button
        class="carousel-control-next"
        type="button"
        data-bs-target="#heroCarousel"
        data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
      </button>
    </div>
  </div>
</section>

<div class="container">
  <?php if (!empty($data['populer'])) : ?>
    <section class="popular-section py-5">
      <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
          <h2>
            <i class="bi bi-fire text-warning"></i>
            Anime Populer
          </h2>

          <a href="<?= BASEURL; ?>/anime/populer" class="lihat-semua">
            Lihat Semua
          </a>
        </div>

        <div class="row g-4">
          <?php foreach ($data['populer'] as $index => $anime) : ?>
            <div class="col-lg-4">
              <div class="trending-card">
                <img
                  src="<?= BASEURL; ?>/images/cover/<?= $anime['cover']; ?>"
                  alt="<?= $anime['judul']; ?>">

                <div class="trending-content">
                  <span class="badge bg-warning text-dark mb-2">
                    #<?= $index + 1; ?> Populer
                  </span>

                  <h3>
                    <?= $anime['judul']; ?>
                  </h3>

                  <p>
                    <?= mb_strimwidth(strip_tags($anime['sinopsis']), 0, 120, '...'); ?>
                  </p>

                  <div class="mb-3">
                    <span class="rating">
                      <i class="bi bi-star-fill"></i>
                      <?= $anime['rating']; ?>
                    </span>

                    <span class="ms-3">
                      EP <?= $anime['episode']; ?>
                    </span>
                  </div>

                  <a
                    href="<?= BASEURL; ?>/episode/detail/<?= $anime['slug']; ?>"
                    class="btn btn-warning">
                    <i class="bi bi-play-fill"></i>
                    Tonton Sekarang
                  </a>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <hr>
  <?php endif; ?>

  <?php if (!empty($data['terbaru'])) : ?>
    <section class="container py-5">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="section-title">
          Anime Terbaru
        </h2>

        <a
          href="<?= BASEURL; ?>/anime/terbaru"
          class="lihat-semua">
          Lihat Semua
        </a>
      </div>

      <div class="row">
        <?php foreach ($data['terbaru'] as $anime) : ?>
          <?php require '../app/views/templates/anime_card.php'; ?>
        <?php endforeach; ?>
      </div>
    </section>
    <hr>
  <?php endif; ?>

  <?php if (!empty($data['ongoing'])) : ?>
    <section class="container py-4">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Anime Ongoing</h2>

        <a
          href="<?= BASEURL; ?>/anime/ongoing"
          class="lihat-semua">
          Lihat Semua
        </a>
      </div>

      <div class="row">
        <?php foreach ($data['ongoing'] as $anime) : ?>
          <?php require '../app/views/templates/anime_card.php'; ?>
        <?php endforeach; ?>
      </div>
    </section>
    <hr>
  <?php endif; ?>

  <?php if (!empty($data['completed'])) : ?>
    <section class="container py-4">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Anime Completed</h2>

        <a
          href="<?= BASEURL; ?>/anime/completed"
          class="lihat-semua">
          Lihat Semua
        </a>
      </div>

      <div class="row">
        <?php foreach ($data['completed'] as $anime) : ?>
          <?php require '../app/views/templates/anime_card.php'; ?>
        <?php endforeach; ?>
      </div>
    </section>
    <hr>
  <?php endif; ?>

  <?php if (!empty($data['jadwal'])) : ?>
    <section class="release-section py-5">
      <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
          <h2>Jadwal Rilis Anime</h2>

          <a
            href="<?= BASEURL; ?>/jadwal"
            class="lihat-semua">
            Lihat Semua
          </a>
        </div>

        <div class="row">
          <?php
          $hari = [
            'Senin',
            'Selasa',
            'Rabu',
            'Kamis',
            'Jumat',
            'Sabtu',
            'Minggu'
          ];
          foreach ($hari as $h) :
          ?>
            <div class="col-lg-3 col-md-6 mb-4">
              <div class="schedule-card-home">
                <h4><?= $h; ?></h4>

                <?php if (!empty($data['jadwal'][$h])) : ?>
                  <ul>
                    <?php foreach ($data['jadwal'][$h] as $anime) : ?>
                      <li>
                        <a
                          href="<?= BASEURL; ?>/anime/detail/<?= $anime['slug']; ?>"
                          class="text-decoration-none text-body">
                          <?= $anime['judul']; ?>
                        </a>

                        <small class="d-block text-secondary">
                          <?= substr($anime['jam_rilis'], 0, 5); ?>
                          <?= $anime['timezone']; ?>
                        </small>
                      </li>
                    <?php endforeach; ?>
                  </ul>

                <?php else : ?>
                  <p class="text-muted mb-0">
                    Tidak ada jadwal.
                  </p>
                <?php endif; ?>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <hr>
  <?php endif; ?>

  <?php if (!empty($data['genre'])) : ?>
    <section class="genre-section py-5">
      <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
          <h2>Genre Populer</h2>

          <a
            href="<?= BASEURL; ?>/genre"
            class="lihat-semua">
            Lihat Semua
          </a>
        </div>

        <div class="genre-wrapper">
          <?php foreach ($data['genre'] as $genre) : ?>
            <a
              href="<?= BASEURL; ?>/genre/detail/<?= $genre['slug']; ?>"
              class="genre-item">
              <?= $genre['nama_genre']; ?>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
  <?php endif; ?>
</div>