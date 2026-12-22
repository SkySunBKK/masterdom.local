<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\ProposalController;
use App\Http\Controllers\StepController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\AppealController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\AdminController;

Route::get('/', [PageController::class, 'index'])->name('index');
Route::get('/registration', [PageController::class, 'registration'])->name('registration');
Route::get('/auth', [PageController::class, 'auth'])->name('auth');
Route::post('/register', [UserController::class, 'register'])->name('register');
Route::post('/login', [UserController::class, 'login'])->name('login');
Route::post('/logout', [PageController::class, 'logout'])->name('logout');
Route::post('/theme/toggle', [PageController::class, 'toggleTheme'])->name('theme.toggle');

Route::get('/services', [PageController::class, 'services'])->name('services.index');
Route::get('/services/{serviceType}', [PageController::class, 'serviceShow'])->name('services.show');
Route::get('/executors', [PageController::class, 'executors'])->name('executors.index');
Route::get('/executors/{executor}', [PageController::class, 'executorShow'])->name('executors.show');
Route::get('/how-it-works', [PageController::class, 'howItWorks'])->name('how');
Route::get('/contacts', [PageController::class, 'contacts'])->name('contacts');
Route::post('/contacts', [PageController::class, 'contactStore'])->name('contacts.store');

Route::middleware('role:customer,executor')->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/portfolio', [ProfileController::class, 'addPortfolio'])->name('profile.portfolio.add');
    Route::post('/profile/portfolio/{portfolio}/delete', [ProfileController::class, 'deletePortfolio'])->name('profile.portfolio.delete');
    Route::post('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    Route::get('/support', [AppealController::class, 'index'])->name('support.index');
    Route::post('/support', [AppealController::class, 'store'])->name('support.store');
    Route::get('/support/{petition}', [AppealController::class, 'show'])->name('support.show');
    Route::post('/support/{petition}/message', [AppealController::class, 'message'])->name('support.message');
});


Route::middleware('role:customer,executor,admin')->group(function () {
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.readAll');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'read'])->name('notifications.read');
});

Route::middleware('role:customer')->group(function () {
    Route::get('/applications', [ApplicationController::class, 'index'])->name('applications.index');
    Route::get('/applications/create', [ApplicationController::class, 'create'])->name('applications.create');
    Route::post('/applications', [ApplicationController::class, 'store'])->name('applications.store');
    Route::get('/applications/{application}', [ApplicationController::class, 'show'])->name('applications.show');
    Route::get('/applications/{application}/edit', [ApplicationController::class, 'edit'])->name('applications.edit');
    Route::post('/applications/{application}', [ApplicationController::class, 'update'])->name('applications.update');
    Route::post('/applications/{application}/cancel', [ApplicationController::class, 'cancel'])->name('applications.cancel');
    Route::post('/applications/{application}/choose-executor', [ApplicationController::class, 'chooseExecutor'])->name('applications.chooseExecutor');
    Route::post('/applications/{application}/confirm', [StepController::class, 'confirmOrder'])->name('applications.confirm');
    Route::post('/applications/{application}/revision', [StepController::class, 'returnOrder'])->name('applications.revision');
    Route::post('/proposals/{proposal}/accept', [ProposalController::class, 'accept'])->name('proposals.accept');
    Route::post('/proposals/{proposal}/reject', [ProposalController::class, 'reject'])->name('proposals.reject');
    Route::post('/applications/{application}/review', [ReviewController::class, 'store'])->name('reviews.store');
    Route::post('/steps/{step}/confirm', [StepController::class, 'confirm'])->name('steps.confirm');
    Route::post('/steps/{step}/revision', [StepController::class, 'revision'])->name('steps.revision');
});

Route::middleware('role:executor')->group(function () {
    Route::get('/executor/applications', [ApplicationController::class, 'available'])->name('executor.applications');
    Route::post('/applications/{application}/proposals', [ProposalController::class, 'store'])->name('proposals.store');
    Route::post('/proposals/{proposal}', [ProposalController::class, 'update'])->name('proposals.update');
    Route::post('/proposals/{proposal}/withdraw', [ProposalController::class, 'withdraw'])->name('proposals.withdraw');
    Route::get('/executor/orders', [ApplicationController::class, 'executorOrders'])->name('executor.orders');
    Route::post('/applications/{application}/steps', [StepController::class, 'store'])->name('steps.store');
    Route::post('/steps/{step}', [StepController::class, 'update'])->name('steps.update');
    Route::post('/steps/{step}/start', [StepController::class, 'start'])->name('steps.start');
    Route::post('/steps/{step}/submit', [StepController::class, 'submit'])->name('steps.submit');
    Route::post('/applications/{application}/submit', [StepController::class, 'submitOrder'])->name('applications.submit');
    Route::post('/services', [ServiceController::class, 'store'])->name('executor.services.store');
    Route::post('/services/{service}', [ServiceController::class, 'update'])->name('executor.services.update');
    Route::post('/services/{service}/delete', [ServiceController::class, 'destroy'])->name('executor.services.delete');
});

Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::get('/users/{user}', [AdminController::class, 'userShow'])->name('users.show');
    Route::post('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update');
    Route::post('/users/{user}/block', [AdminController::class, 'toggleUser'])->name('users.toggle');
    Route::get('/applications', [AdminController::class, 'applications'])->name('applications');
    Route::get('/applications/{application}', [AdminController::class, 'applicationShow'])->name('applications.show');
    Route::post('/applications/{application}/block', [AdminController::class, 'toggleApplication'])->name('applications.toggle');
    Route::get('/executors', [AdminController::class, 'executors'])->name('executors');
    Route::post('/executors/{user}/moderate', [AdminController::class, 'moderateExecutor'])->name('executors.moderate');
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories');
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::post('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
    Route::post('/categories/{category}/deactivate', [CategoryController::class, 'destroy'])->name('categories.destroy');
    Route::post('/subcategories', [CategoryController::class, 'storeSubcategory'])->name('subcategories.store');
    Route::post('/subcategories/{subcategory}', [CategoryController::class, 'updateSubcategory'])->name('subcategories.update');
    Route::post('/subcategories/{subcategory}/deactivate', [CategoryController::class, 'destroySubcategory'])->name('subcategories.destroy');
    Route::post('/service-types', [CategoryController::class, 'storeServiceType'])->name('serviceTypes.store');
    Route::post('/service-types/{serviceType}', [CategoryController::class, 'updateServiceType'])->name('serviceTypes.update');
    Route::post('/service-types/{serviceType}/deactivate', [CategoryController::class, 'destroyServiceType'])->name('serviceTypes.destroy');
    Route::get('/reviews', [AdminController::class, 'reviews'])->name('reviews');
    Route::post('/reviews/{review}/toggle', [AdminController::class, 'toggleReview'])->name('reviews.toggle');
    Route::get('/appeals', [AdminController::class, 'appeals'])->name('appeals');
    Route::post('/contact-messages/{contactMessage}/status', [AdminController::class, 'contactStatus'])->name('contacts.status');
    Route::get('/appeals/{petition}', [AdminController::class, 'appealShow'])->name('appeals.show');
    Route::post('/appeals/{petition}/reply', [AdminController::class, 'appealReply'])->name('appeals.reply');
    Route::post('/appeals/{petition}/status', [AdminController::class, 'appealStatus'])->name('appeals.status');
});
