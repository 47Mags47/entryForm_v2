<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::redirect('/', '/dashboard');

## TEST
##################################################
Route::get('/test', fn() => Inertia::render('test'))->name('test');

### GUEST
##################################################
Route::middleware('guest')->group(function () {
    Route::name('auth.')->group(function () {
        Route::get('/auth/login',                                            fn() => Inertia::render('auth/login'))->name('user.login');
        Route::post('/auth/login',                                           [App\Http\Controllers\Auth\UserController::class,  'login'])->name('user.login');
        Route::get('/auth/create',                                           [App\Http\Controllers\Auth\UserController::class,  'create'])->name('user.create');
        Route::post('/auth/create',                                          [App\Http\Controllers\Auth\UserController::class,  'store'])->name('user.store');
    });
});

### AUTH
##################################################
Route::middleware('auth')->group(function () {
    Route::name('auth.')->group(function () {
        Route::post('/auth/logout',                                          [App\Http\Controllers\Auth\UserController::class,  'logout'])->name('user.logout');
        Route::resource('/auth/select-division',                             App\Http\Controllers\Auth\SelectDivisionController::class)->only('index', 'store');
    });


    Route::name('administrate.')->prefix('/administrate')->group(function () {
        Route::resource('/divisions',                                            App\Http\Controllers\Administrate\DivisionController::class)->except('show');
        Route::resource('/cities',                                               App\Http\Controllers\Administrate\CityController::class)->except('show');
    });

    Route::middleware('current.division')->group(function () {
        Route::get('/dashboard',                                             fn() => Inertia::render('dashboard/index'))->name('dashboard.index');
    });
});
