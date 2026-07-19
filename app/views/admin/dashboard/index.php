<div class="container-fluid py-4">
  <div class="row">

    <!-- Anime -->
    <div class="col-lg-3 col-md-6 mb-4">
      <div class="dashboard-card">
        <div>
          <h5>Total Anime</h5>

          <h2><?= number_format($data['totalAnime']); ?></h2>
        </div>
        <i class="bi bi-film dashboard-icon"></i>
      </div>
    </div>

    <!-- Episode -->
    <div class="col-lg-3 col-md-6 mb-4">
      <div class="dashboard-card">
        <div>
          <h5>Total Episode</h5>

          <h2><?= number_format($data['totalEpisode']); ?></h2>
        </div>
        <i class="bi bi-collection-play dashboard-icon"></i>
      </div>
    </div>

    <!-- Genre -->
    <div class="col-lg-3 col-md-6 mb-4">
      <div class="dashboard-card">
        <div>
          <h5>Total Genre</h5>

          <h2><?= number_format($data['totalGenre']); ?></h2>
        </div>
        <i class="bi bi-tags dashboard-icon"></i>
      </div>
    </div>

    <!-- Fansub -->
    <div class="col-lg-3 col-md-6 mb-4">
      <div class="dashboard-card">
        <div>
          <h5>Total Fansub</h5>

          <h2><?= number_format($data['totalFansub']); ?></h2>
        </div>
        <i class="bi bi-people dashboard-icon"></i>
      </div>
    </div>
  </div>

  <div class="row mt-4">
    <div class="col-lg-6">
      <div class="dashboard-box">
        <h4>Anime Terbaru</h4>
        <ul class="list-group list-group-flush">
          <?php foreach ($data['animeTerbaru'] as $anime): ?>
            <li class="list-group-item">
              <?= $anime['judul']; ?>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>

    <div class="col-lg-6">
      <div class="dashboard-box">
        <h4>Jadwal Hari Ini</h4>
        <ul class="list-group list-group-flush">
          <?php if (count($data['jadwalHariIni'])): ?>
            <?php foreach ($data['jadwalHariIni'] as $jadwal): ?>
              <li class="list-group-item d-flex justify-content-between">
                <span>
                  <?= $jadwal['judul']; ?>
                </span>

                <span class="badge bg-warning text-dark">
                  <?= date('H:i', strtotime($jadwal['jam_rilis'])); ?>
                  <?= $jadwal['timezone']; ?>
                </span>
              </li>
            <?php endforeach; ?>

          <?php else: ?>
            <li class="list-group-item text-muted">
              Tidak ada jadwal hari ini.
            </li>
          <?php endif; ?>
        </ul>
      </div>
    </div>
  </div>
</div>