<!DOCTYPE html>
<html
  lang="en"
  class="light-style customizer-hide"
  dir="ltr"
  data-theme="theme-default"
  data-assets-path="<?= base_url() ?>public/tp/assets/"
  data-template="vertical-menu-template-free">

<head>
  <meta charset="utf-8" />
  <meta
    name="viewport"
    content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

  <title>Daftar | Presisi Lampura</title>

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
        <!-- Register Card -->
        <div class="card">
          <div class="card-body">
            <!-- Logo -->
            <div class="app-brand justify-content-center mt-3">
                  <img src="<?= base_url() ?>public/ikon/polres-putih.png" width="200" alt="<?= base_url() ?>public/ikon/polres-full.png">
            </div>
            <?= view('Myth\Auth\Views\_message_block') ?>
            <form id="formAuthentication" class="mb-3" action="<?= url_to('register') ?>" method="post">
              <?= csrf_field() ?>
              <div class="mb-2">
                <label for="nik" class="form-label"><?= lang('Auth.nik') ?></label>
                <input
                  type="text"
                  class="form-control <?php if (session('errors.nik')) : ?>is-invalid<?php endif ?>"
                  name="nik"
                  placeholder="Masukan <?= lang('Auth.nik') ?>" value="<?= old('nik') ?>"
                  autofocus />
              </div>
              <div class="mb-2">
                <label for="email" class="form-label"><?= lang('Auth.email') ?></label>
                <input type="email" class="form-control <?php if (session('errors.email')) : ?>is-invalid<?php endif ?>" name="email" aria-describedby="emailHelp" placeholder="Masukan <?= lang('Auth.email') ?>" value="<?= old('email') ?>" />
                <small id="emailHelp" class="form-text text-muted"><?= lang('Auth.weNeverShare') ?></small>
              </div>
              <div class="mb-2">
                <label for="nama_lengkap" class="form-label">NAMA LENGKAP</label>
                <input type="text" class="form-control" name="nama_lengkap" placeholder="Masukan Nama Lengkap" />
              </div>
              <div class="mb-2">
                <label for="no_hp" class="form-label">NO HANDPHONE</label>
                <input type="tel" class="form-control" name="no_hp" placeholder="Masukan No Handphone" />
              </div>
              <div class="mb-2 form-password-toggle">
                <label class="form-label" for="password"><?= lang('Auth.password') ?></label>
                <div class="input-group input-group-merge">
                  <input
                    type="password"
                    class="form-control <?php if (session('errors.password')) : ?>is-invalid<?php endif ?>"
                    name="password"
                    placeholder="Masukan <?= lang('Auth.password') ?>" autocomplete="off"
                    aria-describedby="password" />
                  <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                </div>
              </div>
              <div class="mb-3 form-password-toggle">
                <label class="form-label" for="pass_confirm"><?= lang('Auth.repeatPassword') ?></label>
                <div class="input-group input-group-merge">
                  <input
                    type="password"
                    class="form-control <?php if (session('errors.pass_confirm')) : ?>is-invalid<?php endif ?>"
                    name="pass_confirm"
                    placeholder="<?= lang('Auth.repeatPassword') ?>" autocomplete="off"
                    aria-describedby="password" />
                  <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                </div>
              </div>
              <button type="submit" class="btn btn-primary d-grid w-100"><?= lang('Auth.register') ?></button>
            </form>

            <p class="text-center">
              <span><?= lang('Auth.alreadyRegistered') ?></span>
              <a href="<?= url_to('login') ?>">
                <span><?= lang('Auth.signIn') ?></span>
              </a>
            </p>
          </div>
        </div>
        <!-- Register Card -->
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