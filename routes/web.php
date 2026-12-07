<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/latihan', function () {
    return view('latihan', [
        'nama' => 'Doly Immanuel',
        'kelas' => 'XII Mipa 2'
    ]);
});