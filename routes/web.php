<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AssistantController;
use App\Http\Controllers\RecordController;


Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
Route::post('/masuk', [AuthController::class, 'login'])->name('login.post');

Route::middleware(['supabase.auth'])->group(function () {
Route::view('/', 'dashboard')->name('dashboard');
Route::view('/activity', 'activity')->name('activity');

Route::get('/records', [RecordController::class, 'index'])->name('records');
Route::post('/records', [RecordController::class, 'store'])->name('records.store');
Route::get('/records/export', [RecordController::class, 'exportCsv'])->name('records.export');

Route::view('/assistant', 'assistant')->name('assistant');
Route::post('/assistant/send', [AssistantController::class, 'sendMessage'])->name('ai.send');

Route::get('/user', [AuthController::class, 'profile'])->name('user_flex');
Route::put('/user/update', [AuthController::class, 'update'])->name('user.update');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});