<?php

use Illuminate\Support\Facades\Route;

Route::get('/',[\App\Http\Controllers\LoginController::class,'index']);
Route::get('login',[\App\Http\Controllers\LoginController::class,'index'])->name('login');
Route::post('action-login',[\App\Http\Controllers\LoginController::class,'actionLogin'])->name('action-login');
Route::get('sign-out',[\App\Http\Controllers\LoginController::class,'logout'])->name('sign-out');

Route::prefix('admin')->group(function(){
    Route::resource('dashboard', \App\Http\Controllers\ADMIN\DashboardController::class);
    Route::resource('user', \App\Http\Controllers\ADMIN\UserController::class);
    Route::resource('blog', \App\Http\Controllers\ADMIN\BlogController::class);
});
// resource di atas akan menghasilkan get, post, put, delete, dll secara otomatis disesuaikan berdasarkann kebutuhan


Route::get('/', function () {
    return view('welcome');
});

// route get : melihat, membaca

Route::get('belajar', [\App\Http\Controllers\BelajarController::class, 'index']);
//belajar sebagai route
// index sebagai function
Route::get('aritmatika', [\App\Http\Controllers\BelajarController::class, 'create']);
Route::get('aritmatika/tambah', [\App\Http\Controllers\BelajarController::class, 'tambah']);
Route::get('aritmatika/kurang', [\App\Http\Controllers\BelajarController::class, 'kurang']);
Route::get('aritmatika/bagi', [\App\Http\Controllers\BelajarController::class, 'bagi'])->name('aritmatika.bagi');
Route::get('aritmatika/kali', [\App\Http\Controllers\BelajarController::class, 'kali'])->name('aritmatika.kali');

Route::post('tambah-action', [\App\Http\Controllers\BelajarController::class, 'tambahAction'])->name('tambah-action');
Route::post('kurang-action', [\App\Http\Controllers\BelajarController::class, 'kurangAction'])->name('kurang-action');
Route::post('bagi-action', [\App\Http\Controllers\BelajarController::class, 'bagiAction'])->name('bagi-action');
Route::post('kali-action', [\App\Http\Controllers\BelajarController::class, 'kaliAction'])->name('kali-action');
