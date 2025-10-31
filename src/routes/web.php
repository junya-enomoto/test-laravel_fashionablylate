<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use Laravel\Fortify\Fortify;
use Laravel\Fortify\Http\Controllers\AuthenticatedSessionController;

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
Fortify::loginView(function () {
    return view('login');
});
Fortify::registerView(function () {
    return view('auth.register');
});

Route::get('/', [ContactController::class, 'showForm'])->name('contact.form');

Route::get('/confirm', [ContactController::class, 'showConfirm'])->name('contact.confirm');
Route::post('/confirm', [ContactController::class, 'confirm'])->name('confirm_post'); 
Route::post('confirm/store', [ContactController::class, 'confirmStore'])->name('contact.store'); 

Route::get('/thanks', [ContactController::class, 'thanks'])->name('thanks');

Route::get('/admin', [AdminController::class, 'index'])->middleware('auth')->name('admin.index');
Route::get('/admin/seach', [AdminController::class, 'search'])->name('admin.search');
Route::get('/admin/export', [AdminController::class, 'export'])->name('admin.export');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [ContactController::class, 'store']);

Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
Route::post('/login', [AuthenticatedSessionController::class, 'store']);

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy']);

Route::get('/modal', [AdminController::class, 'modal']);