<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// ==============================
// 🏠 HALAMAN UTAMA
// ==============================
$routes->get('/', 'HomeUser::home');
$routes->get('homeUser/home', 'HomeUser::home');
$routes->get('homeUser/about', 'HomeUser::about');
$routes->get('homeUser/contact', 'HomeUser::contact');
// ==============================
// 🔐 AUTHENTIKASI ADMIN & USER
// ==============================
//Login dengan Auth Google
$routes->get('/login-google', 'AuthController::redirectToGoogle');
$routes->get('/google-callback', 'AuthController::handleGoogleCallback');

// Login & Logout Admin
$routes->match(['get', 'post'], '/login', 'AuthController::login');
$routes->get('/logout', 'AuthController::logout');

// Login & Logout User
$routes->get('/login', 'AuthController::loginUser'); // duplikat
$routes->match(['get', 'post'], '/loginUser', 'AuthController::loginUser');
$routes->get('/logoutUser', 'AuthController::logoutUser');

// Register User
$routes->get('/registerUser', 'AuthController::registerUser'); // tampilkan form
$routes->post('/registerUser', 'AuthController::saveRegisterUser'); // simpan data
$routes->get('/register', 'AuthController::registerUser'); // duplikat
$routes->post('/register', 'AuthController::registerUser'); // duplikat

// ==============================
// 👤 PROFIL USER
// ==============================
$routes->get('/homeUser/profile', 'ProfileController::index');
$routes->post('/homeUser/updateProfile', 'ProfileController::update');
$routes->post('/homeUser/updatePassword', 'HomeUser::updatePassword');

// ==============================
// 🍽️ PRODUK / MENU (User Side)
// ==============================
$routes->get('/homeUser/produk', 'HomeUser::produk');
$routes->get('/keranjang/jumlah', 'CheckoutController::jumlahKeranjang');
$routes->get('/keranjang/jumlah', 'CheckoutController::jumlahItemKeranjang');


// ==============================
// 🛒 CHECKOUT & KERANJANG
// ==============================
$routes->post('/tambah-ke-keranjang', 'CheckoutController::tambahKeKeranjang');
$routes->get('/checkout', 'CheckoutController::checkout');
$routes->get('/homeUser/checkout', 'CheckoutController::checkout', ['filter' => 'authuser']);
$routes->post('/homeUser/updateJumlah', 'CheckoutController::updateJumlah');
$routes->post('/homeUser/updateJumlahAjax', 'CheckoutController::updateJumlahAjax');
$routes->get('/checkout/hapus/(:num)', 'CheckoutController::hapus/$1');
$routes->get('/homeUser/hapusItem/(:num)', 'CheckoutController::hapusItem/$1');
$routes->get('/checkout/clear', 'CheckoutController::clear');

// =======================
// ROUTES UNTUK USER - PENGIRIMAN
// =======================

$routes->group('homeUser', ['namespace' => 'App\Controllers'], function ($routes) {
    $routes->get('pengiriman', 'PengirimanController::index');
    $routes->get('pengiriman/desa/(:num)', 'PengirimanController::desa/$1'); // Ambil desa berdasarkan kecamatan
    $routes->post('pengiriman/simpan', 'PengirimanController::simpan'); // Simpan data pengiriman
});

// ==============================
// 💳 PEMBAYARAN & KONFIRMASI
// ==============================
$routes->get('/payment', 'PaymentController::index');
$routes->post('/payment/proses', 'PaymentController::proses');
$routes->post('/simpan-transaksi', 'CheckoutController::simpanTransaksi');
$routes->get('/konfirmasi', 'PaymentController::konfirmasi');
$routes->post('/konfirmasi/simpan', 'PaymentController::simpanKonfirmasi');

// ==============================
// 📜 RIWAYAT & CETAK NOTA
// ==============================
$routes->get('/riwayat', 'RiwayatController::index', ['filter' => 'authuser']);
$routes->get('/riwayat/cetak/(:num)', 'RiwayatController::cetak/$1', ['filter' => 'authuser']);
// Routes.php
$routes->post('riwayat/terimaPesanan/(:num)', 'RiwayatController::terimaPesanan/$1');



// ==============================
// 🛠️ DASHBOARD & ADMIN PANEL
// ==============================
$routes->get('admin', 'Admin::dashboard', ['filter' => 'auth']);
$routes->get('admin/dashboard', 'Admin::dashboard', ['filter' => 'auth']);

// ==============================
// 📦 CRUD: DAFTAR MENU
// ==============================
$routes->get('/daftarMenu', 'DaftarMenuController::index');
$routes->get('/daftarMenu/show/(:num)', 'DaftarMenuController::show/$1');
$routes->get('/daftarMenu/create', 'DaftarMenuController::create');
$routes->post('/daftarMenu/store', 'DaftarMenuController::store');
$routes->get('/daftarMenu/edit/(:num)', 'DaftarMenuController::edit/$1');
$routes->post('/daftarMenu/update/(:num)', 'DaftarMenuController::update/$1');
$routes->post('/daftarMenu/delete/(:num)', 'DaftarMenuController::delete/$1');
$routes->post('daftarMenu/deleteMinuman/(:num)', 'DaftarMenuController::deleteMinuman/$1');

// ==============================
// 🥤 CRUD: MINUMAN
// ==============================
$routes->get('/menuMinuman', 'MinumanController::index');
$routes->get('/menuMinuman/show/(:num)', 'MinumanController::show/$1');
$routes->get('/menuMinuman/create', 'MinumanController::create');
$routes->post('/menuMinuman/store', 'MinumanController::store');
$routes->get('/menuMinuman/edit/(:num)', 'MinumanController::edit/$1');
$routes->post('/menuMinuman/update/(:num)', 'MinumanController::update/$1');
$routes->post('/menuMinuman/delete/(:num)', 'MinumanController::delete/$1');
$routes->post('menuMinuman/deleteMinuman/(:num)', 'MinumanController::deleteMinuman/$1');

// ==============================
// 🐐 CRUD: AQIQAH
// ==============================
$routes->get('/aqiqah', 'AqiqahController::index');
$routes->get('/aqiqah/show/(:num)', 'AqiqahController::show/$1');
$routes->get('/aqiqah/create', 'AqiqahController::create');
$routes->post('/aqiqah/store', 'AqiqahController::store');
$routes->get('/aqiqah/edit/(:num)', 'AqiqahController::edit/$1');
$routes->post('/aqiqah/update/(:num)', 'AqiqahController::update/$1');
$routes->post('/aqiqah/delete/(:num)', 'AqiqahController::delete/$1');
$routes->post('aqiqah/deleteAqiqah/(:num)', 'AqiqahController::deleteMinuman/$1');

// ==============================
// 📥 CRUD: PESANAN
// ==============================
$routes->get('/pesanan', 'pesananController::index');
$routes->get('/pesanan/show/(:num)', 'pesananController::show/$1');
$routes->get('/pesanan/create', 'pesananController::create');
$routes->post('/pesanan/store', 'pesananController::store');
$routes->get('/pesanan/edit/(:num)', 'pesananController::edit/$1');
$routes->post('/pesanan/update/(:num)', 'pesananController::update/$1');
$routes->post('/pesanan/delete/(:num)', 'pesananController::delete/$1');

// ==============================
// 👤 CRUD: DATA CUSTOMER
// ==============================
$routes->get('admin/dataCustomer', 'DataCustomerController::index');
$routes->get('admin/dataCustomer/create', 'DataCustomerController::create');
$routes->post('admin/dataCustomer/store', 'DataCustomerController::store');
$routes->get('admin/dataCustomer/edit/(:num)', 'DataCustomerController::edit/$1');
$routes->post('admin/dataCustomer/update/(:num)', 'DataCustomerController::update/$1');
$routes->post('admin/dataCustomer/delete/(:num)', 'DataCustomerController::delete/$1');

// ==============================
// 📊 TRANSAKSI ADMIN
// ==============================
$routes->get('/transaksiAdmin', 'AdminTransaksiController::index', ['filter' => 'auth']);
$routes->post('/transaksiAdmin/ubahStatus/(:num)', 'AdminTransaksiController::ubahStatus/$1', ['filter' => 'auth']);
$routes->post('/transaksiAdmin/uploadBukti/(:num)', 'AdminTransaksiController::uploadBukti/$1');
$routes->get('/transaksiAdmin/cetak/(:num)', 'AdminTransaksiController::cetak/$1');

$routes->get('/admin/pesanan', 'PesananController::index');
$routes->get('/admin/pesanan/detail/(:num)', 'PesananController::detail/$1', ['filter' => 'auth']);

// ------------------- ADMIN ONGKIR -------------------

$routes->group('admin/ongkir', ['namespace' => 'App\Controllers\Admin'], function ($routes) {
    $routes->get('/', 'OngkirController::index', ['filter' => 'auth']);
    $routes->post('tambah-kecamatan', 'OngkirController::tambahKecamatan');

    $routes->get('edit/(:num)', 'OngkirController::editKecamatan/$1', ['filter' => 'auth']);
    $routes->post('update/(:num)', 'OngkirController::updateKecamatan/$1');
    $routes->get('delete/(:num)', 'OngkirController::deleteKecamatan/$1');

    // ===== Desa
    $routes->get('desa/(:num)', 'OngkirController::detailDesa/$1', ['filter' => 'auth']);
    $routes->post('desa/(:num)/tambah', 'OngkirController::tambahDesa/$1'); // ⬅ Tambah ini
    $routes->get('desa/(:num)/edit/(:num)', 'OngkirController::editDesa/$1/$2', ['filter' => 'auth']);
    $routes->post('desa/(:num)/update/(:num)', 'OngkirController::updateDesa/$1/$2');
    $routes->get('desa/(:num)/delete/(:num)', 'OngkirController::deleteDesa/$1/$2');
});

$routes->get('/konfirmasi/ulang/(:num)', 'KonfirmasiController::formUlang/$1');
$routes->post('/konfirmasi/uploadUlang/(:num)', 'KonfirmasiController::uploadUlang/$1');

$routes->get('admin/dataStok', 'Admin\StokController::index');
$routes->post('admin/dataStok/update', 'Admin\StokController::update');

$routes->get('laporan/penjualan/harian', 'LaporanController::rekapPerHari');
$routes->get('laporan/penjualan/bulanan', 'LaporanController::rekapBulanan');
$routes->get('laporan/penjualan/tahunan', 'LaporanController::rekapTahunan');

$routes->get('laporan/penjualan/detail', 'LaporanController::detail');
$routes->get('laporan/penjualan/detail-per-tanggal', 'LaporanController::detailPerTanggal');
$routes->get('laporan/penjualan/bulanan/detail', 'LaporanController::detailPerBulan');

//exsport per hari
$routes->get('laporan/penjualan/harian', 'LaporanController::rekapPerHari');
$routes->get('laporan/penjualan/detail', 'LaporanController::detail');
$routes->get('laporan/penjualan/pdf', 'LaporanController::exportPDF');
$routes->get('laporan/penjualan/excel', 'LaporanController::exportExcel');

//exsport bulanan
$routes->get('laporan/penjualan/bulanan/detail', 'LaporanController::detailPerBulan');
$routes->get('laporan/penjualan/bulanan/detail/pdf', 'LaporanController::cetakDetailBulanPDF');
$routes->get('laporan/penjualan/bulanan/detail/excel', 'LaporanController::exportDetailBulanExcel');
//exsport tahunan
$routes->get('laporan/penjualan/tahunan/pdf', 'LaporanController::exportRekapTahunanPDF');
$routes->get('laporan/penjualan/tahunan/excel', 'LaporanController::exportRekapTahunanExcel');

//routes laporan penjualan
$routes->get('/laporan-penjualan', 'LaporanPenjualanController::index');
$routes->post('/laporan-penjualan/filter', 'LaporanPenjualanController::filter');
$routes->get('admin/laporan-penjualan', 'LaporanPenjualanController::index');

$routes->get('admin/laporan-penjualan/excel', 'LaporanPenjualanController::exportExcel');
$routes->get('admin/laporan-penjualan/pdf', 'LaporanPenjualanController::exportPDF');

$routes->group('admin', ['namespace' => 'App\Controllers\Admin'], function ($routes) {
    $routes->get('laporan-stok', 'LaporanStokController::index');
    $routes->get('laporan-stok/export-excel', 'LaporanStokController::exportExcel');
    $routes->get('laporan-stok/export-pdf', 'LaporanStokController::exportPdf');
});



// Supir Auth
$routes->get('/supir/login', 'SupirAuth::login');
$routes->post('/supir/login', 'SupirAuth::attemptLogin');
$routes->get('/supir/register', 'SupirAuth::register');
$routes->post('/supir/register', 'SupirAuth::attemptRegister');
$routes->get('/supir/logout', 'SupirAuth::logout');

// Supir Dashboard
$routes->get('/supir/dashboard', 'SupirDashboard::index');
$routes->post('/supir/upload-foto/(:num)', 'SupirDashboard::uploadFoto/$1');
$routes->get('/supir/detail/(:num)', 'SupirDashboard::detail/$1');
