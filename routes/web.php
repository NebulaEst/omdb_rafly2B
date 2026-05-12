<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PanelControl\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/',[AuthController::class,'index'])->name('login');
Route::get('/register',[AuthController::class,'register']);
Route::post('/register',[AuthController::class,'register_process'])->name('singup');
Route::post('/login',[AuthController::class,'login'])->name('signin');
Route::get('/logout',[AuthController::class,'logout'])->name('signout');

Route::prefix('controlpanel')->middleware('check.login')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});
