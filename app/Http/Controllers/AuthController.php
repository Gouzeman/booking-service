<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    //вывод страницы авторизации
    function showLogin(Request $request) {
      return view('auth.login');
    }

    // функция для авторизации пользователя
    function login(Request $request) {

    }

    //вывод страницы регистрации
    function showRegister(Request $request) {
        return view('auth.register');
    }

    //функция для регистрации и авторизации пользователя
    function register(Request $request) {

    }

    // функция для завершения сессии
    function logout(Request $request) {

    }
}
