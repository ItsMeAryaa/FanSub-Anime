<section class="page-header">
  <div class="container">
    <h1>Genre Anime</h1>

    <p>
      Jelajahi anime berdasarkan genre favoritmu.
    </p>
  </div>
</section>

<section class="container py-5">
  <div class="row">
    <?php if (!empty($data['genre'])) : ?>
      <?php foreach ($data['genre'] as $genre) : ?>
        <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
          <a
            href="<?= BASEURL; ?>/genre/detail/<?= $genre['slug']; ?>"
            class="text-decoration-none">
            <div class="card h-100 shadow-sm genre-card">
              <div class="card-body text-center">
                <h5 class="mb-2">
                  <?= $genre['nama_genre']; ?>
                </h5>

                <small class="text-muted">
                  <?= $genre['total_anime']; ?> Anime
                </small>
              </div>
            </div>
          </a>
        </div>
      <?php endforeach; ?>
    <?php else : ?>
      <div class="col-12">
        <div class="alert alert-warning text-center">
          Belum ada genre.
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>