<!DOCTYPE html>

<!-- =========================================================
* Sneat - Bootstrap 5 HTML Admin Template - Pro | v1.0.0
==============================================================

* Product Page: https://themeselection.com/products/sneat-bootstrap-html-admin-template/
* Created by: ThemeSelection
* License: You must have a valid license purchased in order to legally use the theme for your project.
* Copyright ThemeSelection (https://themeselection.com)

=========================================================
 -->
<!-- beautify ignore:start -->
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

  <title>Lupa Kata Sandi | Presisi Lampura</title>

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
      <div class="authentication-inner py-4">
        <!-- Forgot Password -->
        <div class="card">
          <div class="card-body">
            <!-- Logo -->
            <div class="app-brand justify-content-center mt-3">
            <img src="<?= base_url() ?>public/ikon/polres-putih.png" width="200" alt="<?= base_url() ?>public/ikon/polres-full.png">
            </div>
            <!-- /Logo -->
            <h4 class="mb-2"><?= lang('Auth.forgotPassword') ?> 🔒</h4>
            <p class="mb-4"><?= lang('Auth.enterEmailForInstructions') ?></p>
            <?= view('Myth\Auth\Views\_message_block') ?>
            <form id="formAuthentication" class="mb-3" action="<?= url_to('forgot') ?>" method="post">
              <?= csrf_field() ?>
              <div class="mb-3">
                <label for="email" class="form-label"><?= lang('Auth.emailAddress') ?></label>
                <input
                  type="email"
                  class="form-control <?php if (session('errors.email')) : ?>is-invalid<?php endif ?>"
                  name="email"
                  aria-describedby="emailHelp" placeholder="<?= lang('Auth.email') ?>"
                  autofocus />
              </div>
              <div class="invalid-feedback">
                <?= session('errors.email') ?>
              </div>
              <button type="submit" class="btn btn-primary d-grid w-100"><?= lang('Auth.sendInstructions') ?></button>
            </form>
            <div class="text-center">
              <a href="<?= url_to('login') ?>" class="d-flex align-items-center justify-content-center">
                <i class="bx bx-chevron-left scaleX-n1-rtl bx-sm"></i>
                Kembali <?= lang('Auth.signIn') ?>
              </a>
            </div>
          </div>
        </div>
        <!-- /Forgot Password -->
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