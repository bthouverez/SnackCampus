<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Home page
Route::get('/', function () {
    return view('pages.index');
})->name('home');

// Redirection after login (admin or user)
Route::get('/redirect', [AdminController::class, 'redirectTo'])->middleware('auth');

// User dashboard
Route::middleware(['auth:sanctum', 'verified'])->get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

// Admin dashboard
Route::get('/admin/orders', [AdminController::class, 'orders'])->name('admin.orders')->middleware('is_admin');
Route::get('/admin/stock', [AdminController::class, 'stock'])->name('admin.stock')->middleware('is_admin');


// Disable some JetStream routes
Route::get('/register', function() {
    return redirect('/login');
});
Route::post('/register', function() {
    return redirect('/login');
});
Route::get('/user/profile', function() {
    return redirect('/dashboard');
});
Route::post('/user/profile', function() {
    return redirect('/dashboard');
});

Route::get('/profile', function() {
    return redirect('/dashboard');
});

// Quick CSS template integration
$pages = ['about', 'blog', 'blog-details', 'contact', 'gallery', 'index', 'menu', 'reservation', 'stuff'];
foreach ($pages as $page)
{
    Route::get('/{page}', function ($page) {
        return view('pages.'.$page);
    });
}

