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

// Route::get('/editing', function () {
//     return view('admin.editing');
// });

/* Auth Routes */

Route::get('/', [AuthController::class , 'index'] )-> name('login');

Route::post('/', [AuthController::class , 'authenticate'] );

Route::post('/logout', [AuthController::class , 'logout'] )-> name('logout');

Route::get('/register', [AuthController::class , 'register'] )-> name('register');
Route::post('/register', [AuthController::class , 'store'] );
Route::get('/register/show', [AuthController::class , 'show'] )-> name('register.show');

// End Auth Routes

// Admin Routes

// Alumni Routes
Route::get('/master-alumni', [AdminController::class , 'indexAlumni'] )-> name('alumnis.index')-> middleware('auth');
Route::get('/master-alumni/show', [AdminController::class , 'showAlumni'] )-> name('alumnis.show')-> middleware('auth');
Route::get('/master-alumni/{alumni}/edit', [AdminController::class , 'editAlumni'] )-> name('alumnis.edit')-> middleware('auth');
Route::put('/master-alumni/{alumni}', [AdminController::class , 'updateAlumni'] )-> name('alumnis.update')-> middleware('auth');
Route::delete('/master-alumni/{alumni}', [AdminController::class , 'destroyAlumni'] )-> name('alumnis.destroy')-> middleware('auth');

Route::get('/alumni-create', [AdminController::class , 'createAlumni'] )-> name('alumnis.create')-> middleware('auth');
Route::post('/alumni-create', [AdminController::class , 'storeAlumni'] )-> name('alumnis.store')-> middleware('auth');
// End Alumni Routes

// Events Routes
Route::get('/master-event', [AdminController::class , 'indexEvent'] )-> name('events.index')-> middleware('auth');
Route::get('/master-event/show', [AdminController::class , 'showEvent'] )-> name('events.show')-> middleware('auth');
Route::get('/master-event/{event}/edit', [AdminController::class , 'editEvent'] )-> name('events.edit')-> middleware('auth');
Route::put('/master-event/{event}', [AdminController::class , 'updateEvent'] )-> name('events.update')-> middleware('auth');
Route::delete('/master-event/{event}', [AdminController::class , 'destroyEvent'] )-> name('events.destroy')-> middleware('auth');

Route::get('/event-create', [AdminController::class , 'createEvent'] )-> name('events.create')-> middleware('auth');
Route::post('/event-create', [AdminController::class , 'storeEvent'] )-> name('events.store')-> middleware('auth');
// End Event Routes

// Jobfair routes
Route::get('/master-jobfair', [AdminController::class, 'indexJobfair'])-> name('jobfair.index');


Route::get('/jobfair-create', [AdminController::class, 'createJobfair'])-> name('jobfair.create');


// end Jobfair routes

// Beasiswa routes
Route::get('/master-beasiswa', [AdminController::class, 'indexBeasiswa'])-> name('beasiswa.index');


Route::get('/beasiswa-create', [AdminController::class, 'createBeasiswa'])-> name('beasiswa.create');


// end Beasiswa routes

// University Routes

Route::get('/master-university', [AdminController::class , 'indexUniversity'] )-> name('university.index')-> middleware('auth');
Route::get('/master-university/show', [AdminController::class , 'showUniversity'] )-> name('university.show')-> middleware('auth');

// End University Routes

// Job Routes

Route::get('/master-job', [AdminController::class , 'indexJob'] )-> name('job.index')-> middleware('auth');
Route::get('/master-job/show', [AdminController::class , 'showJob'] )-> name('job.show')-> middleware('auth');

// End Job Routes

// Data Tambahan Routes

Route::get('/master-information', [AdminController::class , 'indexInformation'] )-> name('information.index')-> middleware('auth');
Route::get('/master-information/show', [AdminController::class , 'showInformation'] )-> name('information.show')-> middleware('auth');

// End Data Tambahan Routes

// End Admin Routes

// User Routes

Route::get('/dashboard', [UserController::class , 'index'] )-> name('dashboard')-> middleware('auth');
Route::get('/profile', [UserController::class , 'profile'] )-> name('profile')-> middleware('auth');
Route::post('/profile', [UserController::class , 'store'] )-> name('store')-> middleware('auth');

// End User Routes
