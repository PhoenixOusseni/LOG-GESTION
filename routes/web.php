<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PageController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('auth', [PageController::class, 'authentification'])->name('auth');
Route::get('authentification-admin', [PageController::class, 'auth_admin'])->name('auth_admin');
Route::get('inscription', [PageController::class, 'inscription'])->name('inscription');

Route::post('inscription', [AuthController::class, 'register'])->name('register');
Route::post('authentification', [AuthController::class, 'login'])->name('login');
Route::post('login_admin', [AuthController::class, 'login_admin'])->name('login_admin');
Route::post('deconnexion', [AuthController::class, 'logout'])->name('logout');
Route::get('/', [PageController::class, 'home'])->name('home')->middleware('auth');

// Route::get('dashboard', function () {
Route::get('dashboard', [PageController::class, 'dashboard'])->name('dashboard')->middleware('auth');
