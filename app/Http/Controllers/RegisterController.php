<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RegisterController extends Controller
{

    //вывод страницы регистрации
    function create(Request $request) {
        return view('auth.register');
    }

    //функция для регистрации и авторизации пользователя
    function store(Request $request) {

    }
}
