<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;

// Halaman default (welcome)
Route::get('/', function () {
    return view('welcome');
});

// Halaman About
Route::get('/about', function () {
    return view('about');
});

// Halaman Home -> daftar mahasiswa
Route::get('/home', [MahasiswaController::class, 'index']);

// Menampilkan daftar mahasiswa
Route::get('/mahasiswa', [MahasiswaController::class, 'index']);

// Menampilkan detail mahasiswa berdasarkan ID
Route::get('/mahasiswa/{id}', [MahasiswaController::class, 'show']);