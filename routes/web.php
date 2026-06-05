<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserManagementController; // Pastikan Controller ini di-import
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Kelompok Rute yang wajib Login (Middleware Auth)
Route::middleware('auth')->group(function () {
    // Rute Bawaan Laravel Breeze untuk Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Rute CRUD Manajemen User (Modul 5) yang sudah diamankan
    Route::get('/user_management', [UserManagementController::class, 'index'])->name('user-management.index');
    Route::get('/user_management/create', [UserManagementController::class, 'create'])->name('user-management.create');
    Route::post('/user_management', [UserManagementController::class, 'store'])->name('user-management.store');
    Route::get('/user_management/{id}/edit', [UserManagementController::class, 'edit'])->name('user-management.edit');
    Route::put('/user_management/{id}', [UserManagementController::class, 'update'])->name('user-management.update');
    Route::delete('/user_management/{id}', [UserManagementController::class, 'destroy'])->name('user-management.destroy');
});

require __DIR__.'/auth.php';