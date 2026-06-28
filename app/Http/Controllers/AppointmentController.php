<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    // показ всех записей
    function showAll() {

    }

    // показ страницы создания записи
    function showStore() {
        return view('appointment.store');
    }

    //создание записи
    function store(Request $request) {

    }

    function cancel(Request $request) {

    }
}
