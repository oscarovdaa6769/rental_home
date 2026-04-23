<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RentsController;
use App\Http\Controllers\TenantsController;
use App\Http\Controllers\PropertiesController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LeasesController;
Route::get('/', function () {
    return view('welcome');
});

Route::get('/contact', function () {
    return view('contact');
});

Route::get('/rents', [RentsController::class, 'index']);
Route::get('/contact', [RentsController::class, 'index']);
Route::get('/contact', [RentsController::class, 'showForm']);
Route::post('/contact', [RentsController::class, 'submitForm']);
Route::get('/rental', [TenantsController::class, 'index']);
Route::get('/leases', [LeasesController::class, 'index']);
Route::get('/properties', [PropertiesController::class, 'index']);


Route::get('/user', [UserController::class, 'index']);