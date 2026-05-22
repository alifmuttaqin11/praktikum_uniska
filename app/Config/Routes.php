<?php 
 
use CodeIgniter\Router\RouteCollection; 
 
/** 
 * @var RouteCollection $routes 
 */ 
 
// ═══════════════════════════════════════════
// AUTH ROUTES — tidak butuh login
// ═══════════════════════════════════════════
$routes->get('login', 'Auth::login');
$routes->post('login/proses', 'Auth::prosesLogin');
$routes->get('register', 'Auth::register');
$routes->post('register/proses', 'Auth::prosesRegister');
$routes->get('logout', 'Auth::logout');

// ── Halaman Utama (Public) ──
$routes->get('/', 'Beranda::index'); 
$routes->get('tentang', 'Beranda::tentang'); 
$routes->get('pengguna/(:num)', 'Beranda::pengguna/$1'); 
$routes->get('waktu', 'Beranda::waktu');
$routes->get('demo', 'Demo::index');

// ═══════════════════════════════════════════
// ROUTES YANG MEMBUTUHKAN LOGIN
// ═══════════════════════════════════════════
$routes->group('', ['filter' => 'auth'], function ($routes) {
    // Buku - READ boleh semua yang sudah login
    $routes->get('buku', 'Buku::index');
    $routes->get('buku/detail/(:num)', 'Buku::detail/$1');

    // Buku - WRITE hanya admin dan petugas
    $routes->group('buku', ['filter' => 'role'], function ($routes) {
        $routes->get('tambah', 'Buku::tambah');
        $routes->post('simpan', 'Buku::simpan');
        $routes->get('edit/(:num)', 'Buku::edit/$1');
        $routes->post('update/(:num)', 'Buku::update/$1');
        $routes->get('hapus/(:num)', 'Buku::hapus/$1');
    });

    // Area admin - hanya role admin
    $routes->group('admin', ['filter' => 'role:admin'], function ($routes) {
        $routes->get('/', 'Admin\Dashboard::index');
        $routes->get('pengguna', 'Admin\Pengguna::index');
    });
});