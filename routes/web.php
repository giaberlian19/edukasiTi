<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EdukasiController;

// ─── HALAMAN UTAMA ─────────────────────────
Route::get('/', [EdukasiController::class, 'home'])->name('home');
Route::get('/materi', [EdukasiController::class, 'materi'])->name('materi');
Route::get('/about', [EdukasiController::class, 'about'])->name('about');


// ─── KUIS ──────────────────────────────────
Route::prefix('kuis')->group(function () {

    Route::get('/', [EdukasiController::class, 'kuis'])->name('kuis');
    Route::post('/', [EdukasiController::class, 'kuisSubmit'])->name('kuis.submit');

    // Ranking
    Route::get('/ranking', [EdukasiController::class, 'ranking'])->name('kuis.ranking');
    Route::post('/ranking/reset', [EdukasiController::class, 'resetRanking'])->name('kuis.ranking.reset');

});