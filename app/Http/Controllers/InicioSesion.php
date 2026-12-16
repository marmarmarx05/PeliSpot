<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InicioSesion extends Controller
{
    public function get() {
        return view('vista_login');
    }

    public function post() {

    }
}
