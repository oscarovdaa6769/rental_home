<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller;

class MaintenanceController extends Controller
{
    public function index()
    {
        return response()->json([
            'message' => 'api maintenance worked'
        ]);
    }
}
