<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortalController;

Route::get('/', function () {
    $courses = \App\Models\Course::orderBy('title')->get();
    return view('welcome', compact('courses'));
});

Route::get('/auth', [PortalController::class, 'showLogin'])->name('login');
Route::post('/auth', [PortalController::class, 'login']);
Route::get('/register', [PortalController::class, 'showRegister'])->name('register');
Route::post('/register', [PortalController::class, 'register']);
Route::post('/logout', [PortalController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/account', [PortalController::class, 'account'])->name('account');
    Route::get('/application/create', [PortalController::class, 'createApplication'])->name('application.create');
    Route::post('/application', [PortalController::class, 'storeApplication'])->name('application.store');
    Route::post('/review', [PortalController::class, 'storeReview'])->name('review.store');
});

Route::get('/admin', [PortalController::class, 'showAdminLogin'])->name('admin.login');
Route::post('/admin', [PortalController::class, 'adminLogin']);
Route::post('/admin/logout', [PortalController::class, 'adminLogout'])->name('admin.logout');
Route::middleware('admin')->group(function () {
    Route::get('/admin/panel', [PortalController::class, 'adminPanel'])->name('admin.panel');
    Route::patch('/admin/application/{application}', [PortalController::class, 'updateApplicationStatus'])->name('admin.application.status');
});