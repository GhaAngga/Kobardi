<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// --------------------
//  ROUTE AUTH ADMIN
// --------------------
// $routes->get('admin/login', 'AdminController::login');      // Tampilkan form login
// $routes->post('admin/login', 'AdminController::doLogin');   // Proses login
// $routes->get('admin/logout', 'AdminController::logout');    // Proses logout

$routes->get('/', 'Home::index');
$routes->post('/chatbot/send', 'Chatbot::send');

// Public
$routes->get('kamar/(:segment)', 'KamarController::detail/$1');
// Login (tenant/admin)
$routes->get('login', 'AuthController::login');      // tampilkan form
$routes->post('login', 'AuthController::doLogin');   // proses login
$routes->get('logout', 'AuthController::logout');    // logout
$routes->post('ajukanSewa/simpan', 'AjukanSewa::simpan');   // proses login
// ============================
// Tenant ROutes
// ============================
$routes->group('tenant', ['filter' => 'authTenant'], function ($routes) {
   $routes->get('dashboard', 'TenantController::index');
   $routes->get('informasi', 'TenantController::informasiTenant');
   $routes->get('pembayaran', 'TenantController::pembayaran'); //
   $routes->get('bayarSekarang', 'TenantController::bayarSekarang');
   $routes->post('prosesBayar', 'TenantController::prosesBayar'); //
   $routes->get('buktiPembayaranTenant/(:segment)', 'Pembayaran::buktiPembayaranTenant/$1');
   $routes->get('pembayaranValid', 'TenantController::pembayaranBerhasil');
   $routes->get('pembayaranPending', 'TenantController::pembayaranPending');
   $routes->get('profile', 'TenantController::profile');
   $routes->get('settings', 'TenantController::settings');
   $routes->post('update-settings', 'TenantController::updateSettings');
   $routes->post('uploadFoto', 'TenantController::uploadFoto');
   $routes->get('getProfileImg', 'TenantController::getProfileImg');
   $routes->get('ajukanKomplain', 'AjukanKomplain::ajukanKomplain');
   $routes->post('submit_komplain', 'AjukanKomplain::submitKomplain');
   $routes->get('komplain', 'AjukanKomplain::halamanKomplain');
});



// =========================
// Admin Routes 
// =========================
$routes->group('admin', ['filter' => 'authAdmin'], function ($routes) {
   $routes->get('/', 'AdminController::index');

   $routes->get('profile', 'AdminController::profile');
   $routes->get('settings', 'AdminController::settings');
   $routes->post('update-settings', 'AdminController::updateSettings');



   // ... route admin lainnya
   $routes->get('dashboard', 'AdminController::index');
   $routes->get('kamar', 'KamarController::kelolaKamar');

   // menu
   $routes->get('data-tenant', 'TenantController::dataTenant');
   $routes->get('data-pengajuan', 'AjukanSewa::dataPengajuan');
   $routes->get('data-pengajuan/hapus/(:segment)', 'AjukanSewa::hapusPengajuan/$1');
   $routes->post('data-pengajuan/terima/(:segment)', 'AjukanSewa::terima/$1');

   $routes->get('data-komplain', 'AdminKomplainController::index');
   $routes->post('komplain/updateStatusKomplain', 'AdminKomplainController::updateStatus');
   $routes->get('komplain/delete/(:segment)', 'AdminKomplainController::delete/$1');



   $routes->get('riwayatBayar/(:segment)', 'Pembayaran::riwayatBayar/$1');
   $routes->get('buktiPembayaranTenant/(:segment)', 'Pembayaran::buktiPembayaranTenant/$1');

   $routes->post('buatTagihanPembayaran', 'Pembayaran::buatTagihan');
   $routes->get('pembayaran/hapus/(:segment)', 'Pembayaran::hapusTagihan/$1');
   $routes->post('tenant/hapusData/(:segment)', 'TenantController::hapusDataTenant/$1');

   $routes->post('kamar/store', 'KamarController::store');

   $routes->post('pembayaran/updateStatusTagihan/(:segment)', 'Pembayaran::updateStatusTagihan/$1');
   $routes->post('komplain/updateStatusKomplain', 'AdminKomplainController::updateStatus');



   $routes->post('kwitansi/store', 'Pembayaran::kwitansi');

   // kelola kamar - tambah kamar
   $routes->get('kamar/create', 'KamarController::create');
   // $routes->get('kamar/edit', 'KamarController::edit');
   $routes->get('kamar/edit/(:segment)', 'KamarController::edit/$1');
   $routes->post('kamar/update/(:segment)', 'KamarController::update/$1');
   $routes->get('kamar/delete/(:segment)', 'KamarController::delete/$1');
   $routes->post('uploadFoto', 'AdminController::uploadFoto');
});
