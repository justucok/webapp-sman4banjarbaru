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
Route::get('/register/show', [AuthController::class , 'show'] )-> name('register.show');

// End Auth Routes

// Admin Routes

Route::get('/master-alumni', [AdminController::class , 'indexAlumni'] )-> name('alumnis.index')-> middleware('auth');
// Route::get('/master-alumni/{alumni}', [AdminController::class , 'showAlumni'] )-> name('alumnis.show')-> middleware('auth');
Route::get('/master-alumni/{alumni}/edit', [AdminController::class , 'editAlumni'] )-> name('alumnis.edit')-> middleware('auth');
Route::put('/master-alumni/{alumni}/', [AdminController::class , 'updateAlumni'] )-> name('alumnis.update')-> middleware('auth');
Route::delete('/master-alumni/{alumni}', [AdminController::class , 'destroyAlumni'] )-> name('alumnis.destroy')-> middleware('auth');
Route::get('/alumni-create', [AdminController::class , 'createAlumni'] )-> name('alumnis.create')-> middleware('auth');
Route::post('/alumni-create', [AdminController::class , 'storeAlumni'] )-> name('alumnis.store')-> middleware('auth');

Route::get('/master-event', [AdminController::class , 'indexEvent'] )-> name('events.index')-> middleware('auth');
Route::get('/event-create', [AdminController::class , 'createEvent'] )-> name('events.create')-> middleware('auth');
Route::post('/event-create', [AdminController::class , 'storeEvent'] )-> name('events.store')-> middleware('auth');
Route::get('/editing', function () {
    return view('admin.editing');
});

// End Admin Routes

// User Routes

Route::get('/dashboard', [UserController::class , 'index'] )-> name('dashboard')-> middleware('auth');
Route::get('/profile', [UserController::class , 'profile'] )-> name('profile')-> middleware('auth');
Route::post('/profile', [UserController::class , 'store'] )-> name('store')-> middleware('auth');

// End User Routes
