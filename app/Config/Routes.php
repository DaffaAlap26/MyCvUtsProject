<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Rute Halaman Utama (Home)
$routes->get('/', 'Cv::index');

// Rute untuk halaman-halaman lainnya
$routes->get('/pendidikan', 'Cv::pendidikan');
$routes->get('/pengalaman', 'Cv::pengalaman');
$routes->get('/keahlian', 'Cv::keahlian');
$routes->get('/portofolio', 'Cv::portofolio');
