<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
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

/* Auth Routes */

Route::get('/', [AuthController::class , 'index'] )-> name('login');
Route::post('/', [AuthController::class , 'authenticate'] );
Route::post('/logout', [AuthController::class , 'logout'] )-> name('logout');

Route::get('/register', [AuthController::class , 'register'] )-> name('register');
Route::post('/register', [AuthController::class , 'store'] );
Route::get('/auth-confirm', [AuthController::class , 'authConfirm'] )-> name('auth-confirm');

// End Auth Routes

// Admin Routes

Route::get('/master-alumni', [AdminController::class , 'index'] )-> name('master-alumni');
Route::post('/post-alumni', [AdminController::class , 'index'] )-> name('alumni-create');
Route::get('/master-event', [AdminController::class , 'event'] )-> name('master-event');
Route::post('/post-event', [AdminController::class , 'saveEvent'] )-> name('event-create');
// Route::get('/dashboard-admin', function () {
//     return view('layout.admin-dashboard');
// });
// End Admin Routes

// User Routes

Route::get('/dashboard', [UserController::class , 'index'] )-> name('dashboard')-> middleware('auth');
Route::get('/profile', [UserController::class , 'profile'] )-> name('profile')-> middleware('auth');
Route::post('/profile', [UserController::class , 'store'] )-> name('profile-store')-> middleware('auth');

// End User Routes
