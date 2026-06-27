<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DeleteController;
use App\Http\Controllers\EditCafeController;
use App\Http\Controllers\TambahCafeController;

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

// Route::get('/', function () {
//     return view('welcome');
// });

// ADMIN

// index admin
Route::get('/admin', [AdminController::class, 'index'])->name('admin');


// Tambah Data
Route::get('/tambahcafe', [TambahCafeController::class, 'tambahcafe'])->name('tambahcafe');
Route::post('/insertcafe', [TambahCafeController::class, 'insertcafe'])->name('insertcafe');

// Edit Data
Route::get('/tampilcafe/{id}', [EditCafeController::class, 'tampilcafe'])->name('tampilcafe');
Route::post('/updatecafe/{id}', [EditCafeController::class, 'updatecafe'])->name('updatecafe');

// Hapus Data
Route::get('/hapuscafe/{id}', [DeleteController::class, 'hapuscafe'])->name('hapuscafe');


// USER

// Index Website
Route::get('/', [AdminController::class, 'indexuser'])->name('landing');
// user
Route::get('/explore', [AdminController::class, 'explore'])->name('explore');
Route::get('/about', [AdminController::class, 'about'])->name('about');

Route::get('/journeycafe/{id}', [AdminController::class, 'journeycafe'])->name('journeycafe');

// Login
Route::get('/login', [LoginController::class, 'login'])->name('login');
Route::post('/proseslogin', [LoginController::class, 'proseslogin'])->name('proseslogin');

// log out
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');