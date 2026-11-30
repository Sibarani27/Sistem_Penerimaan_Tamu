<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\GuestController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    // Halaman utama langsung ke daftar acara
    Route::get('/', fn () => redirect()->route('events.index'))->name('dashboard');

    // Acara: /acara, /acara/create, /acara/{event}, ...
    Route::resource('acara', EventController::class)
        ->names('events')
        ->parameters(['acara' => 'event']);

    // Tamu per acara: /acara/{event}/tamu, /acara/{event}/tamu/create, ...
    Route::get('/acara/{event}/export', [GuestController::class, 'export'])->name('events.guests.export');
    Route::resource('acara.tamu', GuestController::class)
        ->except('show')
        ->names('events.guests')
        ->parameters(['acara' => 'event', 'tamu' => 'guest'])
        ->scoped();

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});