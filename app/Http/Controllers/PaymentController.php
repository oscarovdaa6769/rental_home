<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller;

class PaymentController extends Controller
{
    public function index()
    {
        return response()->json([
            'message' => 'api payment worked'
        ]);
    }
}
