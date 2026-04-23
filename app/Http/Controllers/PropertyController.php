<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller;

class PropertyController extends Controller
{
    public function index()
    {
        return response()->json([
            'message' => 'api property worked'
        ]);
    }
}
