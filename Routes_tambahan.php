<?php

// =====================================================================
// TAMBAHKAN BARIS-BARIS INI ke file: app/Config/Routes.php
// Letakkan di bawah baris $routes->get('/', 'Home::index');
// =====================================================================

$routes->get('mahasiswa',              'Mahasiswa::index');
$routes->get('mahasiswa/getData',      'Mahasiswa::getData');
$routes->post('mahasiswa/simpan',      'Mahasiswa::simpan');
$routes->get('mahasiswa/hapus/(:num)', 'Mahasiswa::hapus/$1');
