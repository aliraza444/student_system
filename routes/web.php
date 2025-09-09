<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdmissionController;
use App\Http\Controllers\AdminAuthController;

Route::get('/', function () {
    return view('welcome');
});

// ==========================
// Admin Authentication Routes
// ==========================
Route::get('login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

// ==========================
// Admission Form Routes
// ==========================
Route::get('/admission', [AdmissionController::class, 'showForm'])->name('admission.show');
Route::post('/admission', [AdmissionController::class, 'postForm'])->name('admission.post');

// ==========================
// Public Routes
// ==========================
Route::get('/status', [AdmissionController::class, 'checkStatus'])->name('status');
Route::post('/status', [AdmissionController::class, 'postCheckStatus'])->name('status.check');

// ==========================
// Admin Dashboard Routes
// ==========================
Route::middleware('admin')->group(function () {
Route::get('/admin', [AdminAuthController::class, 'index'])->name('admin.index');
Route::get('/admin/edit/{id}', [AdminAuthController::class, 'edit'])->name('admin.edit');
Route::put('/admin/update/{id}', [AdminAuthController::class, 'update'])->name('admin.update');
Route::delete('/admin/delete/{id}', [AdminAuthController::class, 'destroy'])->name('admin.delete');

});

