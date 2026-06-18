<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// =========================================================================
// 1. HALAMAN WEB (FRONTEND)
// =========================================================================
$routes->get('/', 'Home::index');
$routes->get('/tentang-kami', 'Home::tentangKami');
$routes->get('/harga', 'Home::harga');
$routes->get('/fitur-unggulan', 'Home::fiturUnggulan');
$routes->get('/lokasi-cabang', 'Home::lokasiCabang');

// =========================================================================
// DASHBOARD MITRA (WEB)
// =========================================================================
$routes->get('/dashboard_mitra', 'Mitra::index');
$routes->post('/dashboard_mitra/update_profile', 'Mitra::updateProfile');
$routes->post('user/set_location', 'User::setLocation');
// --- GABUNG MITRA ---
$routes->post('mitra/ajukan', 'Home::applyMitra');

// --- REGISTER WEB ---
$routes->get('register', 'Register::index'); 
$routes->post('regist_usr/process', 'Register::process');

// --- LOGIN WEB (ADMIN) ---
$routes->get('login', 'Admin::login');
$routes->post('login/process', 'Admin::process_login');
$routes->get('logout', 'Admin::logout');


// =========================================================================
// 2. DASHBOARD ADMIN (WEB)
// =========================================================================
$routes->get('dashboard_admin', 'Admin::dashboard_admin');
$routes->get('dashboard-admin', 'Admin::dashboard_admin');

// --- MANAJEMEN PRODUK (WEB) ---
$routes->get('product', 'Product::index'); 
$routes->get('dashboard_admin/products', 'Product::index');
$routes->get('product/create', 'Product::create');
$routes->post('product/store', 'Product::store');
$routes->post('admin/product_update/(:num)', 'Product::update/$1'); 
$routes->get('admin/product_delete/(:num)', 'Product::delete/$1');
$routes->get('product/delete/(:num)', 'Product::delete/$1');

// --- MANAJEMEN BOOKING (WEB ADMIN) ---
// SEMUA RUTE ADMIN HARUS BERADA DI DALAM BLOK INI
$routes->group('admin', function($routes) {
    // Admin Booking List
    $routes->get('bookings', 'AdminBooking::index');
    $routes->get('booking/status/(:num)/(:segment)', 'AdminBooking::updateStatus/$1/$2');
    $routes->get('booking/delete/(:num)', 'AdminBooking::delete/$1');
    $routes->get('booking/confirm-table/(:num)/(:any)', 'Booking::confirmWithTable/$1/$2');
    
    // --- MANAJEMEN KEMITRAAN / MITRA (ADMIN) ---
    $routes->get('partnerships', 'AdminPartnership::index');
    $routes->get('partnership/status/(:num)/(:any)', 'AdminPartnership::updateStatus/$1/$2');
    $routes->get('partnership/delete/(:num)', 'AdminPartnership::delete/$1');

    // Admin Food Order
    $routes->get('food-order', 'Admin\FoodOrder::index');
    $routes->get('food-order/status/(:num)/(:segment)', 'Admin\FoodOrder::status/$1/$2');
    $routes->get('food-order/delete/(:num)', 'Admin\FoodOrder::delete/$1');

    // 👇 INI YANG SAYA PERBAIKI (User:: DIUBAH JADI Admin::) 👇
    // Verifikasi User
    $routes->get('acc-account', 'Admin::acc_account_list');
    $routes->get('verify/(:num)/(:segment)', 'Admin::verify_account/$1/$2');
    $routes->get('delete-user/(:num)', 'Admin::delete_user/$1');

    // --- MANAJEMEN TURNAMEN (ADMIN) ---
    $routes->get('tournaments', 'AdminTournament::index');
    $routes->get('tournament', 'AdminTournament::index'); 
    $routes->get('tournament/create', 'AdminTournament::create');
    $routes->post('tournament/store', 'AdminTournament::store');
    $routes->get('tournament/edit/(:num)', 'AdminTournament::edit/$1');
    $routes->post('tournament/update/(:num)', 'AdminTournament::update/$1');
    $routes->get('tournament/delete/(:num)', 'AdminTournament::delete/$1');
    
    // --- MANAJEMEN PESERTA TURNAMEN (ADMIN) ---
    $routes->get('tournament/participants/(:num)', 'AdminTournament::participants/$1');
    $routes->get('tournament/participant-status/(:num)/(:segment)', 'AdminTournament::updateStatus/$1/$2');

    // --- MANAJEMEN BRACKET (ADMIN) ---
    $routes->get('tournament/bracket/(:num)', 'AdminTournament::bracket/$1');
    $routes->get('tournament/generate-bracket/(:num)', 'AdminTournament::generateBracket/$1');
    $routes->post('tournament/update-score', 'AdminTournament::updateScore');
});


// =========================================================================
// 3. DASHBOARD USER (WEB)
// =========================================================================
$routes->get('/dashboard', 'User::index');
$routes->get('/booking', 'Booking::index');
$routes->post('/booking/store', 'Booking::store');
$routes->post('/booking/checkAvailability', 'Booking::checkAvailability');
$routes->post('user/process_order', 'User::process_order'); 

// Payment Gateway (Web)
$routes->get('/payment/(:num)', 'Booking::payment/$1');
$routes->get('payment/index/(:num)', 'Payment::index/$1'); 
$routes->post('payment/process', 'Payment::process');
$routes->get('modules/payment-instruction/(:num)', 'Payment::instruction/$1');

// --- PROSES PENDAFTARAN TURNAMEN DARI POPUP DASHBOARD USER ---
$routes->post('turnamen/store-participant', 'AdminTournament::storeParticipant');


// =========================================================================
// 4. API ROUTES (KHUSUS FLUTTER / MOBILE APP)
// =========================================================================
$routes->group('api', function($routes) {
    // --- AUTHENTICATION ---
    $routes->post('register', 'ApiAuth::register'); 
    $routes->post('login', 'ApiAuth::login');       

    // --- PRODUK (RESTful API STANDARDS) ---
    $routes->get('produk', 'ApiProduk::index');
    $routes->post('produk/tambah', 'ApiProduk::create');
    $routes->post('produk/update/(:num)', 'ApiProduk::update/$1');

    $routes->post('produk/delete/(:num)', 'ApiProduk::delete/$1');
    $routes->delete('produk/delete/(:num)', 'ApiProduk::delete/$1');

    // --- BOOKING & ORDER ---
    $routes->post('booking/create', 'ApiBooking::create');
    $routes->post('order/create', 'ApiOrder::create');
    
    $routes->post('booking/checkAvailability', 'Booking::checkAvailability');
    $routes->post('check_table_status', 'Booking::checkTableStatus');

    // --- ADMIN API (Untuk Aplikasi Admin di HP) ---
    $routes->get('admin/transactions', 'ApiAdmin::getAllTransactions');
    $routes->post('admin/booking/status/(:num)', 'ApiAdmin::updateBookingStatus/$1');
    $routes->post('admin/order/status/(:num)', 'ApiAdmin::updateOrderStatus/$1');
    $routes->get('admin/order/items/(:num)', 'ApiAdmin::getOrderItems/$1');

    // Route History
    $routes->get('history/(:num)', 'ApiHistory::index/$1'); 

    // 👇 RUTE ACC DI DALAM API INI JUGA SAYA PERBAIKI AGAR SINKRON 👇
    $routes->get('acc-account', 'Admin::acc_account_list');
    $routes->get('verify/(:num)/(:segment)', 'Admin::verify_account/$1/$2');
    $routes->get('delete-user/(:num)', 'Admin::delete_user/$1');
});


// =========================================================================
// 5. UTILITIES / DEBUG
// =========================================================================
$routes->get('/tes-koneksi', function() {
    return response()->setJSON([
        'status' => 200,
        'message' => 'Halo Flutter! Koneksi Berhasil Masuk ke CI4',
        'data' => [
            ['name' => 'Data dari Laptop', 'email' => 'laptop@local.com']
        ]
    ]);
});

$routes->get('/generate-password', function() {
    echo password_hash('admin123', PASSWORD_DEFAULT);
});

// 👇 Rute debugging ini juga menggunakan file User yang salah, sudah saya sesuaikan 👇
$routes->get('backend/admin/verify/(:num)/(:segment)', 'Admin::verify_account/$1/$2');
$routes->get('backend/admin/delete-user/(:num)', 'Admin::delete_user/$1');