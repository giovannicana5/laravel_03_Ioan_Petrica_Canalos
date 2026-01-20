<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;

Route::get('/', [PublicController::class, 'homepage'])->name('homepage');
Route::get('/about-us', [PublicController::class, 'aboutUs'])->name('chi-siamo');
Route::get('/service', [PublicController::class, 'service'])->name('servizi');
Route::get('/about-us/detail/{name}', [PublicController::class, 'chiSiamo'])->name('about-us-detail');
Route::get('/service/detail/{name}', [PublicController::class, 'dettaglio'])->name('service-detail');


