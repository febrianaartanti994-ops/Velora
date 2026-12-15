<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AssistantController;
use App\Http\Controllers\AuthController;


Route::get('/register', fn () => view('register_page'))->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');

Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
Route::post('/masuk', [AuthController::class, 'login'])->name('login.attempt');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

 Route::get('/admin', [AdminController::class, 'index'])->name('adminPage');

Route::middleware('auth')->group(function () {
    Route::view('/', 'dashboard')->name('dashboard');
    Route::view('/activity', 'activity')->name('activity');
    Route::view('/records', 'records')->name('records');
    Route::view('/assistant', 'assistant')->name('assistant');
    Route::post('/assistant/send', [AssistantController::class, 'sendMessage'])->name('ai.send');
    Route::view('/user', 'user_flex')->name('user_flex');
});
