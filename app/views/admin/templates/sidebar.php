<?php
$url = explode('/', $_GET['url'] ?? '');
$current = strtolower($url[0]);
?>

<div class="sidebar">
  <div class="logo">
    <img src="<?= BASEURL; ?>/images/logo.png" width="60">

    <h4>FanSub Admin</h4>
  </div>

  <ul>
    <li>
      <a href="<?= BASEURL; ?>/dashboard"
        class="<?= $current == 'dashboard' ? 'active' : ''; ?>">
        <i class="bi bi-speedometer2"></i>
        Dashboard
      </a>
    </li>

    <li>
      <a href="<?= BASEURL; ?>/adminAnime"
        class="<?= $current == 'adminanime' ? 'active' : ''; ?>">
        <i class="bi bi-film"></i>
        Anime
      </a>
    </li>

    <li>
      <a href="<?= BASEURL; ?>/adminEpisode"
        class="<?= $current == 'adminepisode' ? 'active' : ''; ?>">
        <i class="bi bi-collection-play"></i>
        Episode
      </a>
    </li>

    <li>
      <a href="<?= BASEURL; ?>/adminGenre"
        class="<?= $current == 'admingenre' ? 'active' : ''; ?>">
        <i class="bi bi-tags"></i>
        Genre
      </a>
    </li>

    <li>
      <a href="<?= BASEURL; ?>/adminFansub"
        class="<?= $current == 'adminfansub' ? 'active' : ''; ?>">
        <i class="bi bi-collection-play"></i>
        Fansub
      </a>
    </li>

    <li>
      <a href="<?= BASEURL; ?>/adminJadwal"
        class="<?= $current == 'adminjadwal' ? 'active' : ''; ?>">
        <i class="bi bi-calendar-week"></i>
        Jadwal
      </a>
    </li>

    <li>
      <a href="<?= BASEURL; ?>/adminDownload"
        class="<?= $current == 'admindownload' ? 'active' : ''; ?>">
        <i class="bi bi-download"></i>
        Download
      </a>
    </li>

    <li>
      <a href="<?= BASEURL; ?>/adminBanner"
        class="<?= $current == 'adminbanner' ? 'active' : ''; ?>">
        <i class="bi bi-images"></i>
        Banner
      </a>
    </li>

    <li>
      <a href="<?= BASEURL; ?>/adminPengumuman"
        class="<?= $current == 'adminpengumuman' ? 'active' : ''; ?>">
        <i class="bi bi-megaphone"></i>
        Pengumuman
      </a>
    </li>

    <li>
      <a href="<?= BASEURL; ?>/adminBatch"
        class="<?= $current == 'adminbatch' ? 'active' : ''; ?>">
        <i class="bi bi-archive"></i>
        Batch
      </a>
    </li>

    <li>
      <a href="<?= BASEURL; ?>/adminStreaming"
        class="<?= $current == 'adminstreaming' ? 'active' : ''; ?>">
        <i class="bi bi-play-circle"></i>
        Streaming
      </a>
    </li>

    <li>
      <a href="<?= BASEURL; ?>">
        <i class="bi bi-globe2"></i>
        Website FanSub
      </a>
    </li>

    <li>
      <a href="<?= BASEURL; ?>/login/logout">
        <i class="bi bi-box-arrow-right"></i>
        Logout
      </a>
    </li>
  </ul>
</div>