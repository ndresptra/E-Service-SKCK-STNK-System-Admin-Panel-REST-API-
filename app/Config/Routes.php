<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index', ['filter' => 'role:admin']);

$routes->get('/antrian-skck', 'AntrianSkckController::index', ['filter' => 'role:admin']);
$routes->get('antrian-skck/proses/(:num)', 'AntrianSkckController::diproses/$1');
$routes->get('antrian-skck/ditunda/(:num)', 'AntrianSkckController::ditunda/$1');
$routes->get('antrian-skck/selesai/(:num)', 'AntrianSkckController::selesai/$1');

$routes->get('/antrian-stnk', 'AntrianStnkController::index', ['filter' => 'role:admin']);
$routes->get('antrian-stnk/proses/(:num)', 'AntrianStnkController::diproses/$1');
$routes->get('antrian-stnk/ditunda/(:num)', 'AntrianStnkController::ditunda/$1');
$routes->get('antrian-stnk/selesai/(:num)', 'AntrianStnkController::selesai/$1');

$routes->group('antrian', ['namespace' => 'App\Controllers'], function ($routes) {
    $routes->get('/', 'Antrian::index', ['filter' => 'role:admin']);
    $routes->get('tambahAntrianSKCK', 'Antrian::tambahAntrianSKCK');
    $routes->get('tambahAntrianSTNK', 'Antrian::tambahAntrianSTNK');
});
$routes->group('syarat', ['namespace' => 'App\Controllers'], function ($routes) {
    $routes->get('/', 'Antrian::indexx', ['filter' => 'role:admin']);
    $routes->get('createSyarat', 'Antrian::createSyarat');
    $routes->post('storeSyarat', 'Antrian::storeSyarat');
    $routes->get('editSyarat/(:num)', 'Antrian::editSyarat/$1');
    $routes->post('updateSyarat/(:num)', 'Antrian::updateSyarat/$1');
    $routes->post('deleteSyarat/(:num)', 'Antrian::deleteSyarat/$1');
});


$routes->group('api/auth', ['namespace' => 'App\Controllers\Api'], function ($routes) {
    $routes->post('register', 'AuthApi::register');
    $routes->post('login', 'AuthApi::login');
    $routes->post('forgot-password', 'AuthApi::forgotPassword');
});

$routes->group('api', ['namespace' => 'App\Controllers\Api'], function ($routes) {
    $routes->post('antrian-skck/create', 'AntrianSkckController::create');
    $routes->get('antrian-skck/get-nik', 'AntrianSkckController::getNik');
    $routes->post('antrian-stnk/create', 'AntrianStnkController::create');
    $routes->get('antrian-stnk/get-nik', 'AntrianStnkController::getNik');

    $routes->get('antrian/skck', 'AntrianApi::getAntrianSKCK');
    $routes->get('antrian/stnk', 'AntrianApi::getAntrianSTNK');

    $routes->get('user', 'UserApi::getUserInfo');

    $routes->get('riwayat', 'AntrianHistory::index');

    $routes->get('syarat', 'SyaratController::index');
    // uji di postman http://localhost/layanan/api/syarat?kategori=stnk
    // uji di postman http://localhost/layanan/api/syarat?kategori=skck
});

