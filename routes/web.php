<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\CategoryController;

Route::get('/', [PageController::class, 'index'])->name('index');
Route::get('/registration', [PageController::class, 'registration'])->name('registration');
Route::get('/auth', [PageController::class, 'auth'])->name('auth');
Route::post('/register', [UserController::class, 'register'])->name('register');
Route::post('/login', [UserController::class, 'login'])->name('login');
Route::get('/logout', [PageController::class, 'logout'])->name('logout');

Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');

Route::get('/applications', [ApplicationController::class, 'index'])->name('applications.index');
Route::get('/applications/create', [ApplicationController::class, 'create'])->name('applications.create');
Route::post('/applications', [ApplicationController::class, 'store'])->name('applications.store');
Route::get('/applications/{application}/edit', [ApplicationController::class, 'edit'])->name('applications.edit');
Route::post('/applications/{application}', [ApplicationController::class, 'update'])->name('applications.update');

Route::post('/profile/portfolio', [ProfileController::class, 'addPortfolio'])->name('profile.portfolio.add');
Route::post('/profile/portfolio/{portfolio}/delete', [ProfileController::class, 'deletePortfolio'])->name('profile.portfolio.delete');
