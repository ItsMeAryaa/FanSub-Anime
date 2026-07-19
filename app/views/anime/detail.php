<?php require '../app/views/templates/breadcrumb.php'; ?>

<section class="anime-detail py-5">
  <div class="container">
    <div class="row align-items-start">
      <!-- Cover -->
      <div class="col-lg-4">
        <img
          src="<?= BASEURL; ?>/images/cover/<?= $data['anime']['cover']; ?>"
          class="img-fluid detail-cover"
          alt="<?= $data['anime']['judul']; ?>">
      </div>

      <!-- Detail Anime -->
      <div class="col-lg-8">
        <span class="badge bg-warning text-dark mb-3">
          <?= $data['anime']['status']; ?>
        </span>

        <h1><?= $data['anime']['judul']; ?></h1>

        <div class="anime-meta mt-4">
          <span>⭐ <?= $data['anime']['rating']; ?></span>

          <span><?= $data['anime']['episode']; ?> Episode</span>

          <span><?= $data['anime']['studio']; ?></span>

          <span><?= $data['anime']['tipe']; ?></span>

          <span><?= $data['anime']['season']; ?></span>

          <span><?= $data['anime']['tahun']; ?></span>

          <span><?= $data['anime']['durasi']; ?></span>
        </div>

        <div class="mt-4">
          <strong>Genre</strong>

          <div class="anime-genre mt-2">
            <?php foreach (explode(',', $data['anime']['genre']) as $genre): ?>
              <span><?= trim($genre); ?></span>
            <?php endforeach; ?>
          </div>
        </div>

        <hr class="my-4">
        <h4>Sinopsis</h4>

        <p class="anime-synopsis">
          <?= nl2br($data['anime']['sinopsis']); ?>
        </p>
      </div>
    </div>

    <div class="mt-5">
      <h3 class="mb-4">
        Daftar Episode
      </h3>

      <div class="episode-grid">
        <?php foreach ($data['episode'] as $episode): ?>
          <div class="episode-item">
            <img
              src="<?= BASEURL; ?>/images/thumbnail/<?= $episode['thumbnail']; ?>"
              class="episode-thumb"
              alt="Episode">

            <div class="episode-content">
              <h5>
                Episode <?= $episode['nomor_episode']; ?>
              </h5>

              <?php if (!empty($episode['judul_episode'])): ?>
                <small>
                  <?= $episode['judul_episode']; ?>
                </small>
              <?php endif; ?>
            </div>

            <a
              href="<?= BASEURL; ?>/episode/detail/<?= $episode['slug']; ?>"
              class="btn btn-warning">
              <i class="bi bi-play-fill"></i>
              Tonton
            </a>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>