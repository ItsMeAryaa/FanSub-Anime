<section class="page-header">
  <div class="container">
    <span class="badge bg-success px-3 py-2 mb-3">
      Anime Completed
    </span>

    <h1 class="mb-3">
      Anime Completed
    </h1>

    <p>
      Daftar anime yang telah selesai tayang dan seluruh episodenya telah tersedia untuk ditonton.
    </p>

    <div class="mt-4">
      <span class="badge bg-dark px-3 py-2">
        Total Anime :
        <?= $data['totalAnime']; ?>
      </span>
    </div>

    <div class="row text-center mt-5">
      <div class="col-md-4">
        <div class="card border-0 shadow-sm py-3">
          <h3><?= $data['totalAnime']; ?></h3>
          <p class="mb-0 text-body">Anime Completed</p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card border-0 shadow-sm py-3">
          <h3>100%</h3>
          <p class="mb-0 text-body">Episode Lengkap</p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card border-0 shadow-sm py-3">
          <h3>HD</h3>
          <p class="mb-0 text-body">Streaming & Download</p>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="container py-5">
  <?php if (!empty($data['anime'])) : ?>
    <div class="row">
      <?php foreach ($data['anime'] as $anime) : ?>
        <?php require '../app/views/templates/anime_card.php'; ?>
      <?php endforeach; ?>

      <?php require '../app/views/templates/pagination.php'; ?>
    </div>
  <?php else : ?>
    <div class="alert alert-warning text-center">
      Belum ada anime completed.
    </div>
  <?php endif; ?>
</section>