<!DOCTYPE html>
<html
  lang="en"
  class="light-style customizer-hide"
  dir="ltr"
  data-theme="theme-default"
  data-assets-path="../assets/"
  data-template="vertical-menu-template-free">

<head>
  <meta charset="utf-8" />
  <meta
    name="viewport"
    content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

  <title>Masuk | Presisi Lampura</title>

  <meta name="description" content="" />

  <!-- Favicon -->
  <link rel="icon" type="image/x-icon" href="<?= base_url() ?>public/ikon/polres.png" />

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
    rel="stylesheet" />

  <!-- Icons. Uncomment required icon fonts -->
  <link rel="stylesheet" href="<?= base_url() ?>public/tp/assets/vendor/fonts/boxicons.css" />

  <!-- Core CSS -->
  <link rel="stylesheet" href="<?= base_url() ?>public/tp/assets/vendor/css/core.css" class="template-customizer-core-css" />
  <link rel="stylesheet" href="<?= base_url() ?>public/tp/assets/vendor/css/theme-default.css" class="template-customizer-theme-css" />
  <link rel="stylesheet" href="<?= base_url() ?>public/tp/assets/css/demo.css" />

  <!-- Vendors CSS -->
  <link rel="stylesheet" href="<?= base_url() ?>public/tp/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />

  <!-- Page CSS -->
  <!-- Page -->
  <link rel="stylesheet" href="<?= base_url() ?>public/tp/assets/vendor/css/pages/page-auth.css" />
  <!-- Helpers -->
  <script src="<?= base_url() ?>public/tp/assets/vendor/js/helpers.js"></script>

  <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
  <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
  <script src="<?= base_url() ?>public/tp/assets/js/config.js"></script>
</head>

<body>
  <!-- Content -->

  <div class="container-xxl">
    <div class="authentication-wrapper authentication-basic container-p-y">
      <div class="authentication-inner">
        <!-- Register -->
        <div class="card">
          <div class="card-body">
            <!-- Logo -->
            <div class="app-brand justify-content-center mt-3">
              <img src="<?= base_url() ?>public/ikon/polres-putih.png" width="200" alt="<?= base_url() ?>public/ikon/polres-full.png">
            </div>

            <?= view('Myth\Auth\Views\_message_block') ?>
            <form id="formAuthentication" class="mb-3" action="<?= url_to('login') ?>" method="post">
              <?= csrf_field() ?>
              <?php if ($config->validFields === ['email']): ?>
                <div class="mb-3">
                  <label for="login" class="form-label"><?= lang('Auth.email') ?></label>
                  <input
                    type="email"
                    class="form-control <?php if (session('errors.login')) : ?>is-invalid<?php endif ?>"
                    name="login" placeholder="<?= lang('Auth.email') ?>"
                    autofocus />
                  <div class="invalid-feedback">
                    <?= session('errors.login') ?>
                  </div>
                </div>
              <?php else: ?>
                <div class="mb-3">
                  <label for="login" class="form-label"><?= lang('Auth.emailOrNik') ?></label>
                  <input
                    type="tel"
                    class="form-control <?php if (session('errors.login')) : ?>is-invalid<?php endif ?>"
                    name="login" placeholder="<?= lang('Auth.emailOrNik') ?>"
                    autofocus />
                  <div class="invalid-feedback">
                    <?= session('errors.login') ?>
                  </div>
                </div>
              <?php endif; ?>
              <div class="mb-3 form-password-toggle">
                <div class="d-flex justify-content-between">
                  <label class="form-label" for="password"><?= lang('Auth.password') ?></label>
                  <?php if ($config->activeResetter): ?>
                    <a href="<?= url_to('forgot') ?>">
                      <small><?= lang('Auth.forgotYourPassword') ?></small>
                    </a>
                  <?php endif; ?>
                </div>
                <div class="input-group input-group-merge">
                  <input
                    type="password"
                    class="form-control <?php if (session('errors.password')) : ?>is-invalid<?php endif ?>"
                    name="password"
                    placeholder="<?= lang('Auth.password') ?>"
                    aria-describedby="password" />
                  <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                  <div class="invalid-feedback">
                    <?= session('errors.password') ?>
                  </div>
                </div>
              </div>
              <div class="mb-3">
                <?php if ($config->allowRemembering): ?>
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" <?php if (old('remember')) : ?> checked <?php endif ?>/>
                    <label class="form-check-label" for="remember"><?= lang('Auth.rememberMe') ?></label>
                  </div>
                <?php endif; ?>
              </div>
              <div class="mb-3">
                <button class="btn btn-primary d-grid w-100" type="submit"><?= lang('Auth.loginAction') ?></button>
              </div>
            </form>

            <p class="text-center">
              <span>Belum punya akun?</span>
              <?php if ($config->allowRegistration) : ?>
              <a href="<?= url_to('register') ?>">
                <span><?= lang('Auth.needAnAccount') ?></span>
              </a>
              <?php endif; ?>
            </p>
          </div>
        </div>
        <!-- /Register -->
      </div>
    </div>
  </div>


  <!-- Core JS -->
  <!-- build:js assets/vendor/js/core.js -->
  <script src="<?= base_url() ?>public/tp/assets/vendor/libs/jquery/jquery.js"></script>
  <script src="<?= base_url() ?>public/tp/assets/vendor/libs/popper/popper.js"></script>
  <script src="<?= base_url() ?>public/tp/assets/vendor/js/bootstrap.js"></script>
  <script src="<?= base_url() ?>public/tp/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>

  <script src="<?= base_url() ?>public/tp/assets/vendor/js/menu.js"></script>
  <!-- endbuild -->

  <!-- Vendors JS -->

  <!-- Main JS -->
  <script src="<?= base_url() ?>public/tp/assets/js/main.js"></script>

  <!-- Page JS -->

  <!-- Place this tag in your head or just before your close body tag. -->
  <script async defer src="https://buttons.github.io/buttons.js"></script>
</body>

</html>