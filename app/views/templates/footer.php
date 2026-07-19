<footer class="footer">
  <div class="container">
    <div class="row gy-4">
      <div class="col-lg-4">
        <img src="<?= BASEURL; ?>/images/logo.png"
          width="60"
          class="mb-3">

        <h4>FanSub Anime</h4>

        <p>
          Website FanSub Anime yang menyediakan informasi anime,
          streaming, download, dan jadwal rilis anime subtitle Indonesia.
        </p>
      </div>

      <!-- Menu -->
      <div class="col-lg-2">
        <h5>Menu</h5>

        <ul>
          <li>
            <a href="<?= BASEURL; ?>">
              Home
            </a>
          </li>

          <li>
            <a href="<?= BASEURL; ?>/anime">
              Anime
            </a>
          </li>

          <li>
            <a href="<?= BASEURL; ?>/jadwal">
              Jadwal
            </a>
          </li>

          <li>
            <a href="<?= BASEURL; ?>/genre">
              Genre
            </a>
          </li>
        </ul>
      </div>

      <!-- Kategori -->
      <div class="col-lg-3">
        <h5>Kategori</h5>

        <ul>
          <li>Action</li>
          <li>Comedy</li>
          <li>Fantasy</li>
          <li>Romance</li>
        </ul>
      </div>

      <!-- Sosial -->
      <div class="col-lg-3">
        <h5>Ikuti Kami</h5>

        <div class="social">
          <a href="#">
            <i class="bi bi-facebook"></i>
          </a>

          <a href="#">
            <i class="bi bi-instagram"></i>
          </a>

          <a href="#">
            <i class="bi bi-discord"></i>
          </a>

          <a href="#">
            <i class="bi bi-youtube"></i>
          </a>
        </div>
      </div>
    </div>
    <hr>

    <div class="copyright">
      © <?= date('Y'); ?>
      FanSub Anime • Dibuat untuk Project UAS Advance Web Programming
    </div>
  </div>
</footer>

<script src="<?= BASEURL; ?>/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASEURL; ?>/js/script.js"></script>

</body>

</html>