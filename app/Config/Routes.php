<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Dashboard::index');
$routes->get('testdatabase', 'TestDatabase::index');

// Master data: kategori, penulis, penerbit, pelanggan, dan pengguna.
$resources = ['kategori', 'penulis', 'penerbit', 'pelanggan', 'users'];
foreach ($resources as $resource) {
    $routes->get($resource, 'MasterData::index/' . $resource);
    $routes->get($resource . '/create', 'MasterData::create/' . $resource);
    $routes->post($resource . '/store', 'MasterData::store/' . $resource);
    $routes->get($resource . '/(:num)/edit', 'MasterData::edit/' . $resource . '/$1');
    $routes->post($resource . '/(:num)/update', 'MasterData::update/' . $resource . '/$1');
    $routes->post($resource . '/(:num)/delete', 'MasterData::delete/' . $resource . '/$1');
}

// Data buku.
$routes->get('buku', 'Book::index');
$routes->get('buku/create', 'Book::create');
$routes->post('buku/store', 'Book::store');
$routes->get('buku/(:num)', 'Book::show/$1');
$routes->get('buku/(:num)/edit', 'Book::edit/$1');
$routes->post('buku/(:num)/update', 'Book::update/$1');
$routes->post('buku/(:num)/delete', 'Book::delete/$1');

// Transaksi penjualan dan detailnya.
$routes->get('penjualan', 'Sale::index');
$routes->get('penjualan/create', 'Sale::create');
$routes->post('penjualan/store', 'Sale::store');
$routes->get('penjualan/(:num)', 'Sale::show/$1');
$routes->post('penjualan/(:num)/batal', 'Sale::cancel/$1');

// Tempat Sampah Terpusat
$routes->get('trash', 'Trash::index');
$routes->post('trash/(:segment)/(:num)/restore', 'Trash::restore/$1/$2');
$routes->post('trash/(:segment)/(:num)/delete-permanent', 'Trash::deletePermanent/$1/$2');