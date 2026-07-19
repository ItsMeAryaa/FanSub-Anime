<section class="login-page">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-5">
        <div class="login-card">
          <div class="text-center mb-4">
            <img src="<?= BASEURL; ?>/images/logo.png"
              width="80">

            <h2 class="mt-3">
              Login Admin
            </h2>

            <p>
              Silakan login untuk mengelola website FanSub Anime.
            </p>
          </div>

          <form
            action="<?= BASEURL; ?>/login/prosesLogin"
            method="POST">
            <div class="mb-3">
              <label>Username</label>

              <input
                type="text"
                name="username"
                class="form-control"
                required>
            </div>

            <div class="mb-4">
              <label>Password</label>

              <input
                type="password"
                name="password"
                class="form-control"
                required>
            </div>

            <button class="btn btn-warning w-100">
              Login
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>