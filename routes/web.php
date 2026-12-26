<?php

use App\Http\Controllers\BoothController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::view('/guide', 'guide')->name('guide');
Route::get('/booth', [BoothController::class, 'index'])->name('booth');
Route::post('/sessions', [BoothController::class, 'store'])->name('sessions.store');
Route::get('/gallery', [BoothController::class, 'gallery'])->name('gallery');

Route::delete('/gallery/{id}', [BoothController::class, 'destroy'])
    ->whereNumber('id')->name('gallery.destroy');
