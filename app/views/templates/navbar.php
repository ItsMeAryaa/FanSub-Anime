<nav class="navbar navbar-expand-lg navbar-dark shadow-sm sticky-top">
  <div class="container">
    <!-- Logo -->
    <a class="navbar-brand d-flex align-items-center" href="<?= BASEURL; ?>">
      <img src="<?= BASEURL; ?>/images/logo.png"
        alt="Logo"
        width="40"
        height="40"
        class="me-2">

      <span class="fw-bold">FanSub Anime</span>
    </a>

    <!-- Mobile Actions -->
    <div class="mobile-actions d-flex d-lg-none">
      <button class="btn btn-outline-warning btn-search-mobile" id="openSearch">
        <i class="bi bi-search"></i>
      </button>

      <button
        class="navbar-toggler custom-toggler"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#navbarNav"
        id="navbarToggle">

        <span></span>
        <span></span>
        <span></span>
      </button>
    </div>

    <div class="collapse navbar-collapse" id="navbarNav">
      <!-- Menu -->
      <ul class="navbar-nav mx-auto">
        <li class="nav-item">
          <a class="nav-link <?= (isset($data['active']) && $data['active'] == 'home') ? 'active' : ''; ?>"
            href="<?= BASEURL; ?>">
            Home
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link <?= (isset($data['active']) && $data['active'] == 'anime') ? 'active' : ''; ?>"
            href="<?= BASEURL; ?>/anime">
            Anime
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link <?= (isset($data['active']) && $data['active'] == 'ongoing') ? 'active' : ''; ?>"
            href="<?= BASEURL; ?>/anime/ongoing">
            Ongoing
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link <?= (isset($data['active']) && $data['active'] == 'completed') ? 'active' : ''; ?>"
            href="<?= BASEURL; ?>/anime/completed">
            Completed
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link <?= (isset($data['active']) && $data['active'] == 'jadwal') ? 'active' : ''; ?>"
            href="<?= BASEURL; ?>/jadwal">
            Jadwal
          </a>
        </li>

        <li class="nav-item">
          <a
            class="nav-link <?= (isset($data['active']) && $data['active'] == 'genre') ? 'active' : ''; ?>"
            href="<?= BASEURL; ?>/genre">
            Genre
          </a>
        </li>
      </ul>

      <!-- Search -->
      <div class="d-none d-lg-block">
        <form
          action="<?= BASEURL; ?>/search"
          method="GET"
          class="d-flex me-3">
          <input
            type="search"
            class="form-control search-box"
            name="q"
            placeholder="Cari anime..."
            value="<?= $_GET['q'] ?? ''; ?>">

          <button
            class="btn btn-search ms-2"
            type="submit">
            <i class="bi bi-search"></i>
          </button>
        </form>
      </div>
    </div>
  </div>
</nav>

<div class="search-overlay" id="searchOverlay">
  <div class="search-container">
    <form action="<?= BASEURL; ?>/search" method="GET">

      <input
        type="search"
        name="q"
        class="search-input"
        placeholder="Cari anime..."
        autocomplete="off">
    </form>
  </div>
</div>