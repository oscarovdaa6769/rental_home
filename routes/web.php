<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\LeaseController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\RentController;
use App\Http\Controllers\SignupController;
use App\Http\Controllers\TenantController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/contact', function () {
    return view('contact');
});

Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('/dashboard', function () {
        // Check if user is admin
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Access denied. You are not an admin.');
        }
        return view('admin.dashboard');
    })->name('admin.dashboard');
});

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'showForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
    Route::get('/login', [LoginController::class, 'showForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::get('/', function () {
        return view('home');
    })->name('home');
});

Route::get('/layout', function () {
    return view('components.layout');
})->name('components.layout');

Route::get('/admin/user', [UserController::class, 'index']);
Route::post('/make-admin/{id}', [UserController::class, 'makeAdmin']);

Route::get('/contact', [RentController::class, 'index']);

Route::get('/properties', [PropertyController::class, 'index']);
Route::post('/properties', [PropertyController::class, 'store']);

Route::get('/tenant', [TenantController::class, 'index']);
Route::post('/tenant', [TenantController::class, 'store']);

Route::get('/maintenance', [MaintenanceController::class, 'index']);
Route::post('/maintenance', [MaintenanceController::class, 'store']);

Route::get('/lease', [LeaseController::class, 'index']);
Route::post('/lease', [LeaseController::class, 'store']);

Route::get('/payment', function () {
    return view('payment');
});










Route::get('/signup', [SignupController::class, 'showform']);
Route::post('/signup', [SignupController::class, 'store']);
