<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// TEST
Route::get('/', fn() => Inertia::render('test'))->name('home');
