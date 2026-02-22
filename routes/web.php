<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\FirebaseAuthController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\HtmlTemplateController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\ReportsController;

use App\Http\Controllers\ClientsController;

/*
Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');
// */
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

//require __DIR__.'/auth.php';

Route::get('/login', [FirebaseAuthController::class, 'showLogin'])->name('login');
Route::post('/auth/firebase-login', [FirebaseAuthController::class, 'login'])
    ->middleware(['web', 'throttle:firebase-login'])
    ->name('auth.firebase.login');

Route::post('/logout', [FirebaseAuthController::class, 'logout'])
    ->middleware(['auth'])
    ->name('logout');

Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/', fn() => redirect()->route('dashboard'));

    Route::get('/dashboard', [ReportsController::class, 'dashboard'])->name('dashboard');

    Route::get('/users', [UsersController::class, 'index'])->name('users.index');

    Route::resource('templates', HtmlTemplateController::class)->except(['show']);
    Route::resource('newsletters', NewsletterController::class)->except(['show']);
});

Route::get('/clients', [ClientsController::class, 'index'])->name('clients.index');
Route::get('/clients/export', [ClientsController::class, 'export'])->name('clients.export');

