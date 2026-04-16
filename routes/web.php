<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return '
        <h1>Halaman Utama</h1>
        <ul>
            <li><a href="/perkenalan-andika">Perkenalan Andika</a></li>
            <li><a href="/perkenalan-masito">Perkenalan Masito</a></li>
        </ul>
    ';
});

Route::get('/perkenalan-andika', function () {
    return '<h1>Halo! Nama saya Andika Dwi Santoso</h1>
            <p>NIM: 4124003 | Prodi: Sistem Informasi</p>
            <p>Saya siap belajar Laravel! 🚀</p>';
});

Route::get('/perkenalan-masito', function () {
    return '<h1>Hai, aku Masito</h1>
            <p>NIM: 4124011 | Prodi: Sistem Informasi</p>
            <p>Saya siap belajar Laravel! 🚀</p>';
});
