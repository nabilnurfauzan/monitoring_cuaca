<?php

use App\Http\Controllers\WeatherController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Semua rute di bawah ini WAJIB login dulu
Route::middleware('auth')->group(function () {

    // Redirect halaman utama ke daftar data cuaca
    Route::redirect('/', '/cuaca');

    // Route "dashboard" dibutuhkan Breeze (redirect setelah login/register)
    Route::redirect('/dashboard', '/cuaca')->name('dashboard');

    // CRUD Monitoring Cuaca
    Route::get('/cuaca', [WeatherController::class, 'index'])->name('weather.index');
    Route::get('/cuaca/create', [WeatherController::class, 'create'])->name('weather.create');
    Route::post('/cuaca', [WeatherController::class, 'store'])->name('weather.store');
    Route::get('/cuaca/{weather}', [WeatherController::class, 'show'])->name('weather.show');
    Route::get('/cuaca/{weather}/edit', [WeatherController::class, 'edit'])->name('weather.edit');
    Route::put('/cuaca/{weather}', [WeatherController::class, 'update'])->name('weather.update');
    Route::delete('/cuaca/{weather}', [WeatherController::class, 'destroy'])->name('weather.destroy'); // dihapus via AJAX

    // Halaman Profil (update data profil via AJAX)
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profil/update', [ProfileController::class, 'update'])->name('profile.update'); // AJAX

});

require __DIR__.'/auth.php';