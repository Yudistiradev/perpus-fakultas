<?php

namespace Config;

$routes = Services::routes();

// --- SETUP DASAR ---
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('AuthController');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();

// --- 1. LOGIN & REGISTER ---
$routes->get('/', 'AuthController::index');
$routes->post('/auth/login', 'AuthController::login');
$routes->get('/logout', 'AuthController::logout');
$routes->get('/register', 'AuthController::register');
$routes->post('/auth/process_register', 'AuthController::process_register');

// --- 2. DASHBOARD ---
$routes->get('/dashboard', 'BukuController::index');

// --- 3. BUKU (CRUD) ---
$routes->group('buku', function($routes) {
    $routes->get('tambah', 'BukuController::tambah');
    $routes->post('simpan', 'BukuController::simpan');
    $routes->get('delete/(:num)', 'BukuController::delete/$1');
    $routes->get('edit/(:num)', 'BukuController::edit/$1');
    $routes->post('update/(:num)', 'BukuController::update/$1');
});

// --- 4. DATA USER (INI YANG PENTING BUAT SKRG) ---
$routes->get('/data-user', 'BukuController::user'); // Halaman Tabel User

$routes->group('user', function($routes) {
    // Hapus User (Nangkep ID angka)
    $routes->get('delete/(:num)', 'BukuController::delete_user/$1');
    
    // Edit User (Nangkep ID angka)
    $routes->get('edit/(:num)', 'BukuController::edit_user/$1');
    
    // Proses Update (Nangkep ID angka)
    $routes->post('update/(:num)', 'BukuController::update_user/$1');
});

   // Route Dashboard User (Mahasiswa)
    $routes->get('/home', 'BukuController::dashboard_user');
    $routes->get('peminjaman/proses_pinjam/(:num)', 'PeminjamanController::proses_pinjam/$1');
    $routes->get('peminjaman/riwayat', 'PeminjamanController::riwayat');
    $routes->get('peminjaman/kembalikan/(:num)', 'PeminjamanController::kembalikan/$1');
    // Tambahkan baris ini di file app/Config/Routes.php
    $routes->get('user/profil', 'AuthController::profil');
    $routes->get('admin/peminjaman', 'PeminjamanController::daftar_peminjaman');
    // Sesuaikan dengan nama controller kamu, misal: Peminjaman
   // Route untuk halaman Data User (Yang sedang error 404)
    $routes->get('admin/data_user', 'UserController::index'); 
    $routes->get('admin/peminjaman/kembali/(:num)', 'PeminjamanController::kembalikan/$1');
    // Rute untuk User
    $routes->get('user/profil', 'UserController::profil');
    $routes->post('user/update_profil', 'UserController::update_profil'); // <--- INI WAJIB ADA
    // Tambahin di dalem grup admin atau di bawah rute peminjaman yang lain
    $routes->get('admin/peminjaman/selesai/(:num)', 'PeminjamanController::selesai/$1');
    $routes->get('admin/peminjaman/hilang/(:num)', 'PeminjamanController::hilang/$1');
    // --- ROUTE KHUSUS PEMINJAMAN (User & Admin) ---
$routes->post('pinjam/konfirmasi/(:num)', 'PeminjamanController::konfirmasi_pinjam/$1'); // User Proses Pinjam
$routes->get('peminjaman/riwayat', 'PeminjamanController::riwayat'); // User Liat Riwayat

$routes->get('admin/peminjaman', 'PeminjamanController::daftar_peminjaman'); // Admin Liat Data
$routes->get('admin/peminjaman/selesai/(:num)', 'PeminjamanController::selesai/$1'); // Admin Terima Kembali
$routes->get('admin/peminjaman/hilang/(:num)', 'PeminjamanController::hilang/$1'); // Admin Lapor Hilang
    
// File Route Tambahan
if (is_file(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {
    require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}