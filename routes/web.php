<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\ElementController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CategoryController;


Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::group(['middleware' => ['auth']], function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', [HomeController::class, 'index'])->name('home');

    Route::resource('elements', ElementController::class);
    Route::get('export/elements', [ElementController::class, 'export'])->name('elements.export');
    Route::delete('elements/images/{image}', [ElementController::class, 'deleteImage'])->name('elements.images.destroy');
    Route::resource('categories', CategoryController::class);
});
