<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// HALAMAN UTAMA
$routes->get('/', 'Artikel::index');

// DETAIL ARTIKEL
$routes->get('artikel/detail/(:num)', 'Artikel::detail/$1');

// HALAMAN TENTANG
$routes->get('tentang', 'Artikel::tentang');

// FORM TAMBAH
$routes->get('artikel/tambah', 'Artikel::tambah');