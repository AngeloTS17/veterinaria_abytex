<?php

use App\Http\Controllers\LandingController;
use App\Http\Controllers\Site\AppointmentController;
use App\Http\Controllers\Site\ContactController;
use App\Http\Controllers\Site\NewsController;
use App\Http\Controllers\Site\ProductController;
use App\Http\Controllers\Site\ServiceController;
use App\Http\Controllers\Site\TeamController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('home');

Route::get('/servicios', [ServiceController::class, 'index'])->name('servicios.index');
Route::get('/servicios/{slug}', [ServiceController::class, 'show'])->name('servicios.show');

Route::get('/tienda', [ProductController::class, 'index'])->name('tienda.index');
Route::get('/tienda/{slug}', [ProductController::class, 'show'])->name('tienda.show');

Route::get('/noticias', [NewsController::class, 'index'])->name('noticias.index');
Route::get('/noticias/{slug}', [NewsController::class, 'show'])->name('noticias.show');

Route::get('/equipo', [TeamController::class, 'index'])->name('equipo.index');
Route::get('/contacto', [ContactController::class, 'index'])->name('contacto.index');

Route::get('/reservar', [AppointmentController::class, 'create'])->name('reservar.create');
Route::post('/reservar', [AppointmentController::class, 'store'])->name('reservar.store');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
