<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return 'Selamat datang di aplikasi Laravel saya!';
});

Route::get('/tentang', function () {
    return 'Ini adalah halaman Tentang Kami.';
});

Route::get('/kontak', function () {
    return 'Hubungi kami melalui email: diyar@gmail.com';
});

Route::get('/profil/{nama}', function ($nama) {
    return 'Halo, selamat datang di profil ' . $nama . '!';
});

Route::get('/pesanan/{kategori}/{id}', function ($kategori, $id) {
    return 'Menampilkan data pesanan untuk kategori: ' . $kategori . ', dengan ID pesanan: ' . $id;
});