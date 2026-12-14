<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AiAssistantController;

Route::get('/register', function () {
    return view('register_page');
});

Route::get('/masuk', function () {
    return view('login_page');
});

Route::get('/admin', [AdminController::class, 'index'])->name('adminPage');

Route::view('/', 'dashboard')->name('dashboard');
Route::view('/activity', 'activity')->name('activity');
Route::view('/records', 'records')->name('records');
Route::view('/assistant', 'assistant')->name('assistant'); 
Route::post('/assistant/send', [AiAssistantController::class, 'sendMessage'])->name('ai.send');
Route::view('/user', 'user_flex')->name('user_flex');