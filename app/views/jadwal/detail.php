<section class="page-header">
  <div class="container">
    <h1>
      Jadwal Hari <?= $data['hari']; ?>
    </h1>

    <p>
      Anime yang rilis setiap hari <?= $data['hari']; ?>
    </p>
  </div>
</section>

<section class="container py-5">
  <div class="row">
    <?php if (!empty($data['anime'])): ?>
      <?php foreach ($data['anime'] as $anime): ?>
        <?php require '../app/views/templates/anime_card.php'; ?>
      <?php endforeach; ?>
    <?php else: ?>
      <div class="col-12">
        <div class="alert alert-warning">
          Tidak ada anime yang tayang hari <?= $data['hari']; ?>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>