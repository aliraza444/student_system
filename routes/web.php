<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdmissionController;
use App\Http\Controllers\AdminAuthController;

Route::get('/', function () {
    return view('welcome');
})->name('home');
// Single Authentication Routes (for both admin and student)
Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

// Admission Form Routes
Route::get('/admission', [AdmissionController::class, 'showForm'])->name('admission.show');
Route::post('/admission', [AdmissionController::class, 'postForm'])->name('admission.post');

// Student Status Route (protected)
Route::middleware('auth')->group(function () {
    Route::get('/status', [AdmissionController::class, 'showStatus'])->name('status');
    Route::get('/profile/edit', [AdmissionController::class, 'editProfile'])->name('profile.edit');
    Route::post('/profile/update', [AdmissionController::class, 'updateProfile'])->name('profile.update');

});

// Admin Dashboard Routes
Route::middleware('admin')->group(function () {
    Route::get('/admin', [AdminAuthController::class, 'index'])->name('admin.index');
    Route::get('admin.edit', [AdminAuthController::class, 'edit'])->name('admin.edit');
    Route::put('/admin/update/{id}', [AdminAuthController::class, 'update'])->name('admin.update');
    Route::delete('/admin/delete/{id}', [AdminAuthController::class, 'destroy'])->name('admin.delete');
});
