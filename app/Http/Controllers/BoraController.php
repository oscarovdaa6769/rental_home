<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BoraController extends Controller
{
    public function index () {
        return view('Bora');
    }
}
