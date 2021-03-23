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
Route::get('/admin', [AdminController::class, 'index'])->name('admin.index')->middleware('is_admin');


// Disable GET and POST routes on register
Route::get('/register', function() {
    return redirect('/login');
});
Route::post('/register', function() {
    return redirect('/login');
});


// Quick CSS template integration
Route::get('/{page}', function ($page) {
    $pages = ['about', 'blog', 'blog-details', 'contact', 'gallery', 'index', 'menu', 'reservation', 'stuff'];
    if(in_array($page, $pages)) return view('pages.'.$page);
    else return redirect('/');
});
