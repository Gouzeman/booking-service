<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\DoctorController;

// ========================================
// ДЛЯ ГОСТЕЙ
// ========================================

Route::middleware('guest')->group(function () {
    // авторизация
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    // регистрация
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::get('/logout', [AuthController::class, 'logout'])->name('login');

// ========================================
// ТОЛЬКО АВТОРИЗОВАННЫЕ
// ========================================

Route::middleware('auth')->group(function () {

    // страница с записями
    Route::get('/appointment/index', [AppointmentController::class, 'showAll'])->name('appointment.index');

    // создание записи
    Route::get('/appointment/new', [AppointmentController::class, 'create'])->name('appointment.new');
    Route::post('/appointment/new', [AppointmentController::class, 'store']);

    // страница со специалистами
    Route::get('/specialists', [DoctorController::class, 'index'])->name('specialists');
});

// ========================================
// АДМИН
// ========================================

Route::middleware('admin')->group(function () {

});

// ========================================
// ГЛАВНАЯ
// ========================================

Route::get('/', function () {
    return view('index');
})->name('main.index');
