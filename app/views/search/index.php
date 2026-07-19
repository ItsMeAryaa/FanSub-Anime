<section class="page-header">
  <div class="container">
    <h1>
      Hasil Pencarian
    </h1>

    <p>
      Kata kunci :
      <strong><?= htmlspecialchars($data['keyword']); ?></strong>
    </p>
  </div>
</section>

<section class="container py-5">
  <div class="row">
    <?php if (!empty($data['anime'])): ?>
      <?php foreach ($data['anime'] as $anime): ?>
        <?php require '../app/views/templates/anime_card.php'; ?>
      <?php endforeach; ?>

      <!-- <?php require '../app/views/templates/pagination.php'; ?> -->
    <?php else: ?>
      <div class="col-12">
        <div class="alert alert-warning">
          Anime tidak ditemukan.
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>