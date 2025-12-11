<?php

use Illuminate\Support\Facades\Route;


use App\Http\Controllers\PublicController;
use App\Http\Controllers\LettersController;
use App\Http\Controllers\PublicLetterController;
use App\Http\Controllers\Admin\LetterFilesController;

// ----------------------------
// Halaman Publik Website Desa
// ----------------------------

Route::get('/', [PublicController::class, 'index'])->name('home');

Route::get('/profil', [PublicController::class, 'profile'])->name('public.profile');

Route::get('/statistik', [PublicController::class, 'statistik'])->name('statistik');

Route::get('/kontak', [PublicController::class, 'contact'])->name('public.contact');

// API untuk grafik Chart.js
Route::get('/api/statistik', [PublicController::class, 'apiStatistik']);
// Halaman Form Pengajuan Surat (Publik, tanpa login)
Route::get('/pengajuan-surat', [PublicLetterController::class, 'create'])
    ->name('letters.create');
Route::post('/letters', [LettersController::class, 'store'])->name('letters.store');
Route::get('admin/letters/{letter}/file/{field}', [LetterFilesController::class, 'download'])
    ->name('admin.letters.file');

Route::get('admin/letters/{letter}/signature', [LetterFilesController::class, 'signature'])
    ->name('admin.letters.signature');


