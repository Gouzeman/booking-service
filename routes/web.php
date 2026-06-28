<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\DoctorController;

// ========================================
// ДЛЯ ГОСТЕЙ
// ========================================

Route::middleware('guest')->group(function () {
    // авторизация
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);

    // регистрация
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);
});

// выход из сессии
Route::get('/logout', [LoginController::class, 'destroy'])->name('logout');

// ========================================
// ТОЛЬКО АВТОРИЗОВАННЫЕ
// ========================================

Route::middleware('auth')->group(function () {

    // страница с записями
    Route::get('/appointment/index', [AppointmentController::class, 'showAll'])->name('appointment.index');
    // страница с изменением записи
    Route::get('/appointment/edit', [AppointmentController::class, 'edit'])->name('appointment.edit');
    Route::patch('/appointment/edit', [AppointmentController::class, 'update']);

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

// вывод главной страницы
Route::get('/', function () {
    return view('index');
})->name('main.index');
