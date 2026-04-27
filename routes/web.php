    <?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\RentController;
use App\Http\Controllers\SignupController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RentsController;
use App\Http\Controllers\TenantsController;
use App\Http\Controllers\PropertiesController;
use App\Http\Controllers\LeasesController;

use App\Http\Controllers\TenantController;


use App\Http\Controllers\LeaseController;

Route::get('/lease', [LeaseController::class, 'index']);

Route::get('/', function () {
    return view('dashboard');
});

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

    // Home page (after login)
    Route::get('/home', function () {
        return view('home');
    })->name('home');
});

Route::get('/layout', function () {
    return view('components.layout');
})->name('components.layout');

Route::get('/admin/user', [UserController::class, 'index']);
Route::post('/make-admin/{id}', [UserController::class, 'makeAdmin']);

Route::get('/contact', [RentController::class, 'index']);

Route::get('/property', function () {
    return view('property');
});


Route::get('/maintenance', function () {
    return view('maintenance');
});
Route::get('/lease', function () {
    return view('lease');
});
Route::get('/payment', function () {
    return view('payment');
});


Route::resource('tenants', TenantController::class);



Route::get('/tenant', [TenantController::class, 'index'])->name('tenants.index');
Route::post('/tenant', [TenantController::class, 'store']);
Route::delete('/tenant/{tenant}', [TenantController::class, 'destroy']);


Route::resource('leases', LeaseController::class)->only(['index', 'store', 'update', 'destroy']);


Route::get('/signup', [SignupController::class, 'showform']);
Route::post('/signup', [SignupController::class, 'store']);

