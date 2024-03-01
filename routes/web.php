<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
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

Route::get('/', [AuthController::class , 'index'] );

// Route::get('/', function () {
//     return view('dummy');
// });
// Route::get('/', [AuthController::class , 'index'] );
Route::get('/', [AuthController::class , 'index'] );

// Route::get('/', function () {
//     return view('dummy');
// });

Route::get('/master-alumni', [AdminController::class , 'index'] )-> name('master-alumni');

Route::post('/post-alumni', [AdminController::class , 'index'] )-> name('alumni.create');

Route::get('/master-event', [AdminController::class , 'event'] )-> name('master-event');

Route::post('/post-event', [AdminController::class , 'saveEvent'] )-> name('event.create');
