<section class="page-header">
  <div class="container">
    <h1><?= $data['genre']['nama_genre']; ?></h1>

    <p>
      Ditemukan
      <strong><?= count($data['anime']); ?></strong>
      anime pada genre ini.
    </p>
  </div>
</section>

<section class="container py-5">
  <div class="row">
    <?php if (!empty($data['anime'])) : ?>
      <?php foreach ($data['anime'] as $anime) : ?>
        <?php require '../app/views/templates/anime_card.php'; ?>
      <?php endforeach; ?>

      <?php require '../app/views/templates/pagination.php'; ?>
    <?php else : ?>
      <div class="col-12">
        <div class="alert alert-warning text-center">
          Belum ada anime pada genre ini.
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>