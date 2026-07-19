<?php require '../app/views/templates/breadcrumb.php'; ?>
<div class="container">
  <section class="episode-detail py-5">
    <div class="container">
      <div class="row">
        <div class="col-lg-8">
          <h2 class="mb-3">
            <?= $data['episode']['judul']; ?>
            -
            Episode <?= $data['episode']['nomor_episode']; ?>
          </h2>

          <div class="video-player">
            <?php if (!empty($data['streaming'])) : ?>
              <div class="video-wrapper">
                <iframe
                  src="<?= $data['streaming'][0]['embed_url']; ?>"
                  allowfullscreen
                  frameborder="0">
                </iframe>
              </div>
            <?php else : ?>
              <img
                src="<?= BASEURL; ?>/images/thumbnail/<?= $data['episode']['thumbnail']; ?>"
                class="img-fluid rounded">
            <?php endif; ?>
          </div>

          <div class="mt-5">
            <h4>Sinopsis Episode</h4>
            <p>
              <?= nl2br($data['episode']['sinopsis']); ?>
            </p>
          </div>

          <div class="d-flex justify-content-between mt-5">
            <div>
              <?php if ($data['prevEpisode']) : ?>
                <a
                  href="<?= BASEURL; ?>/episode/detail/<?= $data['prevEpisode']['slug']; ?>"
                  class="btn btn-outline-secondary">
                  ← Episode <?= $data['prevEpisode']['nomor_episode']; ?>
                </a>
              <?php endif; ?>
            </div>

            <div>
              <?php if ($data['nextEpisode']) : ?>
                <a
                  href="<?= BASEURL; ?>/episode/detail/<?= $data['nextEpisode']['slug']; ?>"
                  class="btn btn-outline-warning">
                  Episode <?= $data['nextEpisode']['nomor_episode']; ?> →
                </a>
              <?php endif; ?>
            </div>
          </div>
        </div>

        <div class="col-lg-4">
          <div class="sidebar-sticky">
            <div class="download-box">
              <h4>Download Episode</h4>
              <hr>

              <?php if (!empty($data['download'])) : ?>
                <?php foreach ($data['download'] as $download) : ?>
                  <a
                    href="<?= $download['link_download']; ?>"
                    target="_blank"
                    class="btn btn-download d-block mb-2">
                    <?= $download['resolusi']; ?>
                    -
                    <?= $download['server']; ?>
                    (<?= $download['ukuran']; ?>)
                  </a>
                <?php endforeach; ?>
              <?php else : ?>
                <p class="text-muted mb-0">
                  Belum ada link download.
                </p>
              <?php endif; ?>
            </div>
            <hr class="d-none d-lg-block">

            <div class="d-flex justify-content-between align-items-center mb-3 d-none d-lg-block">
              <h5 class="mb-0">
                Episode Lainnya
              </h5>

              <a
                href="<?= BASEURL; ?>/anime/detail/<?= $data['episode']['anime_slug']; ?>"
                class="small text-warning text-decoration-none">
                Lihat Semua
              </a>
            </div>

            <div class="detail-episode-list mt-4 d-none d-lg-block">
              <?php foreach ($data['episodeLain'] as $ep) : ?>
                <a
                  href="<?= BASEURL; ?>/episode/detail/<?= $ep['slug']; ?>"
                  class="detail-episode-item <?= $ep['id_episode'] == $data['episode']['id_episode'] ? 'active' : ''; ?>">
                  <div class="episode-number">
                    EP
                    <?= $ep['nomor_episode']; ?>
                  </div>

                  <img
                    src="<?= BASEURL; ?>/images/thumbnail/<?= $ep['thumbnail']; ?>"
                    class="episode-thumb">

                  <div class="episode-info">
                    <div class="episode-title">
                      <?= $ep['judul_episode']; ?>
                    </div>

                    <small>
                      Episode <?= $ep['nomor_episode']; ?>
                    </small>
                  </div>
                </a>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>