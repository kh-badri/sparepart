<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// --- RUTE YANG WAJIB LOGIN (Dijaga oleh 'auth') ---
$routes->group('', ['filter' => 'auth'], function ($routes) {

    // Rute utama aplikasi
    $routes->get('/', 'Home::index');
    $routes->addRedirect('home', '/'); // Alihkan 'home' ke '/'

    // Rute untuk halaman Akun
    $routes->get('akun', 'Akun::index');
    $routes->post('akun/update_profil', 'Akun::updateProfil');
    $routes->post('akun/update_sandi', 'Akun::updateSandi');

    // --- RUTE UNTUK DATASET (SUDAH DIPERBAIKI) ---
    // Mendefinisikan rute secara manual agar sesuai persis dengan controller dan view
    $routes->get('dataset', 'Dataset::index');
$routes->post('dataset/save', 'Dataset::save');
$routes->post('dataset/upload', 'Dataset::upload');

// TAMBAHKAN DUA BARIS INI
$routes->post('dataset/hapusSemua', 'Dataset::hapusSemua');
$routes->post('dataset/delete/(:num)', 'Dataset::delete/$1');;


$routes->get('analisis', 'Analisis::index');
$routes->post('analisis/proses', 'Analisis::proses');
// --- RUTE BARU DI BAWAH INI ---
$routes->post('analisis/simpan', 'Analisis::simpan'); // Untuk tombol simpan

// [TAMBAHKAN INI] Rute untuk Halaman Rekomendasi
$routes->get('/rekomendasi', 'Rekomendasi::index');
$routes->post('/rekomendasi', 'Rekomendasi::index');

// [TAMBAHKAN BARIS INI]
// Rute untuk menghandle tombol 'Simpan ke History'
$routes->post('/rekomendasi/save_to_history', 'Rekomendasi::save_to_history');


// Rute untuk History
$routes->get('history', 'History::index');
$routes->post('history/delete/(:num)', 'History::delete/$1');   // [BARU]
$routes->post('history/hapusSemua', 'History::hapusSemua'); // [BARU]

    // ... (kode routes lainnya)


});


// --- RUTE UNTUK TAMU (Dijaga oleh 'guest') ---
$routes->group('', ['filter' => 'guest'], function ($routes) {
    $routes->get('login', 'Auth::index', ['as' => 'login']);
    $routes->get('register', 'Auth::register', ['as' => 'register']);
});


// --- RUTE AKSI PUBLIK (Proses Login, Register, Logout) ---
$routes->post('login', 'Auth::login');
$routes->post('register', 'Auth::processRegister');
$routes->get('logout', 'Auth::logout');
