<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Items extends Controller
{
    function get() {
        return view('vista_items');
    }

    function put($item) {

    }

    function delete($item) {
        
    }
}
