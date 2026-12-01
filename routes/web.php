<?php

use App\Http\Controllers\DataPendudukController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\UserController;


Route::inertia('/', 'Welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', [DataPendudukController::class,'dashboard'])->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | Penduduk
    | super_admin + admin
    |--------------------------------------------------------------------------
    */

    Route::middleware(['role:super_admin,admin'])->prefix('data-penduduk')->name('data-penduduk.')->group(function () {

        Route::get('/', [DataPendudukController::class, 'index'])
            ->name('index');

        Route::get('/create', [DataPendudukController::class, 'create'])
            ->name('create');

        Route::post('/', [DataPendudukController::class, 'store'])
            ->name('store');

        Route::get('/{pdk}/edit', [DataPendudukController::class, 'edit'])
            ->name('edit');

        Route::put('/{pdk}', [DataPendudukController::class, 'update'])
            ->name('update');

        Route::delete('/{pdk}', [DataPendudukController::class, 'destroy'])
            ->name('destroy');
    });

    /*
    |--------------------------------------------------------------------------
    | User Management
    | super_admin only
    |--------------------------------------------------------------------------
    */

    Route::middleware([
        'role:super_admin'
    ])->group(function () {

        Route::get('/data-users', [
            UserController::class,
            'index'
        ])->name('data-users.index');

        Route::post('/users', [
            UserController::class,
            'store'
        ])->name('users.store');

        Route::put('/users/{user}', [
            UserController::class,
            'update'
        ])->name('users.update');

        Route::delete('/users/{user}', [
            UserController::class,
            'destroy'
        ]);
    });

});




require __DIR__.'/settings.php';
