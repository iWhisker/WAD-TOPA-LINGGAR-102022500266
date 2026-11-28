<?php

use App\Http\Controllers\TeknisiController;
use Illuminate\Support\Facades\Route;

// Halaman utama langsung diarahkan ke daftar teknisi
Route::redirect('/', '/teknisi');

// Modul Teknisi / Support Staff (CRUD lengkap)
Route::resource('teknisi', TeknisiController::class)
    ->parameters(['teknisi' => 'teknisi'])
    ->except(['show']);
