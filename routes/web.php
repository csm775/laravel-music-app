<?php

use App\Http\Controllers\ApiKeyController;
use App\Http\Controllers\PlaylistController;
use App\Http\Controllers\TrackController;
use App\Http\Middleware\Admin;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', [TrackController::class, 'index'])->name('index');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return Inertia::render('Dashboard');
    })->name('dashboard');

    Route::resource('playlists', PlaylistController::class);
    Route::post('/playlists/{playlist}/tracks/{track}/play', [PlaylistController::class, 'play'])->name('playlists.play');

    Route::resource('dashboard/api-keys', ApiKeyController::class)
        ->parameters(['api-keys' => 'apiKey'])
        ->only(['index', 'store', 'update', 'destroy']);

    Route::middleware(Admin::class)->prefix('tracks')->name('tracks.')->group(function () {
        Route::get('/create', [TrackController::class, 'create'])->name('create');
        Route::post('/', [TrackController::class, 'store'])->name('store');
        Route::get('/{track}/edit', [TrackController::class, 'edit'])->name('edit');
        Route::put('/{track}', [TrackController::class, 'update'])->name('update');
        Route::delete('/{track}', [TrackController::class, 'destroy'])->name('destroy');
    });
});
