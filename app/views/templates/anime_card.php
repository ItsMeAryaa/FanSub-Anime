<div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 mb-4">
  <div class="anime-card h-100">
    <div class="anime-image">
      <img
        src="<?= BASEURL; ?>/images/cover/<?= $anime['cover']; ?>"
        alt="<?= $anime['judul']; ?>">

      <div class="anime-overlay">
        <a
          href="<?= BASEURL; ?>/episode/detail/<?= $anime['episode_slug']; ?>"
          class="btn-watch">
          <i class="bi bi-play-fill"></i>
          Tonton
        </a>
      </div>

      <span class="badge-status">
        <?= $anime['status']; ?>
      </span>

      <span class="badge-rating">
        <i class="bi bi-star-fill"></i>
        <?= number_format($anime['rating'], 2); ?>
      </span>
    </div>

    <div class="anime-content">
      <h5 class="anime-title">
        <?= $anime['judul']; ?>
      </h5>

      <div class="anime-info">
        <span">
          <i class="bi bi-tv mx-1"></i>
          <?= $anime['tipe']; ?>
          </span>

          <span class="mx-3">
            <i class="bi bi-collection-play mx-1"></i>
            EP <?= $anime['episode']; ?>
          </span>
      </div>

      <div class="anime-genre">
        <?php
        $genre = explode(',', $anime['genre']);
        foreach ($genre as $g) :
        ?>
          <span>
            <?= trim($g); ?>
          </span>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</div>