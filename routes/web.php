<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortfolioController;

Route::get('/', [PortfolioController::class, 'index'])->name('portfolio.index');
Route::get('/edit-profil', [PortfolioController::class, 'edit'])->name('profile.edit');
Route::post('/profile/update', [PortfolioController::class, 'updateProfile'])->name('profile.update');
Route::post('/moments/store', [PortfolioController::class, 'storeMoment'])->name('moments.store');
Route::post('/certificates/store', [PortfolioController::class, 'storeCertificate'])->name('certificates.store');