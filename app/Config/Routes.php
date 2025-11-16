<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('CvController');
$routes->setDefaultMethod('index');
// ... (pengaturan default CI4 lainnya)

// --------------------------------------------------------------------
// ROUTE UTAMA (LANDING PAGE CV)
// --------------------------------------------------------------------
$routes->get('/', 'CvController::index');
// Jika Anda ingin membuat halaman terpisah:
$routes->get('cv/pendidikan', 'CvController::pendidikan'); 
$routes->get('cv/pengalaman', 'CvController::pengalaman'); 
$routes->get('cv/keahlian', 'CvController::keahlian'); 

// --------------------------------------------------------------------
// ROUTE HALAMAN DETAIL RIWAYAT LENGKAP
// --------------------------------------------------------------------
// Route ini akan digunakan oleh tombol 'LIHAT RIWAYAT SAYA' 
// dan link 'Riwayat Lengkap' di navbar.
$routes->get('detail_riwayat', 'CvController::detailRiwayat');
// $routes->get('cv/portofolio', 'CvController::portofolio');

// ====================================================================
// ROUTE BARU: UNTUK MENYAJIKAN FOTO PRIVATE DARI CONTROLLER
// ====================================================================
// URL akan menjadi: /cvcontroller/showPrivateImage/CV_anjar.jpg
$routes->get('cvcontroller/showPrivateImage/(:any)', 'CvController::showPrivateImage/$1');

