<section class="page-header">
  <div class="container">
    <h1>Jadwal Rilis Anime</h1>
    <p>
      Jadwal update anime setiap hari berdasarkan waktu rilis.
    </p>
  </div>
</section>

<section class="container py-5">
  <?php foreach ($data['jadwal'] as $hari => $list) : ?>
    <div class="mb-5">
      <h2 class="mb-4">
        <i class="bi bi-calendar-week me-2 text-warning"></i>
        <?= $hari; ?>
      </h2>

      <?php if (!empty($list)) : ?>
        <div class="row">
          <?php foreach (array_slice($list, 0, 3) as $anime): ?>
            <div class="col-lg-6 mb-3">
              <a href="<?= BASEURL; ?>/episode/detail/<?= $anime['episode_slug']; ?>"
                class="text-decoration-none">
                <div class="schedule-card">
                  <img
                    src="<?= BASEURL; ?>/images/cover/<?= $anime['cover']; ?>"
                    class="schedule-cover">

                  <div class="schedule-content">
                    <h5>
                      <?= $anime['judul']; ?>
                    </h5>

                    <div class="schedule-time">
                      <i class="bi bi-clock-fill"></i>
                      <?= date('H:i', strtotime($anime['jam_rilis'])); ?>
                      <?= $anime['timezone']; ?>
                    </div>
                  </div>
                  <i class="bi bi-chevron-right schedule-arrow"></i>
                </div>
              </a>
            </div>

            <?php if (count($list) > 3): ?>
              <div class="schedule-more">
                <a href="<?= BASEURL; ?>/jadwal/hari/<?= strtolower($hari); ?>">
                  Lihat Semua
                  <i class="bi bi-arrow-right"></i>
                </a>
              </div>
            <?php endif; ?>
          <?php endforeach; ?>
        </div>
      <?php else : ?>
        <div class="alert alert-light border">
          Belum ada anime yang dijadwalkan pada hari <?= $hari; ?>.
        </div>
      <?php endif; ?>
    </div>
  <?php endforeach; ?>
</section>