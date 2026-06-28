<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LoginController extends Controller
{
    //вывод страницы авторизации
    function create(Request $request) {
      return view('auth.login');
    }

    // функция для авторизации пользователя
    function store(Request $request) {

    }

    // функция для завершения сессии
    function destroy(Request $request) {

    }
}
