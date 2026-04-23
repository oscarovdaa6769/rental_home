<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LeasesController extends Controller
{
    public function index(){
        return view('contact');
    }

    public function store(Request $request){
        $name = $request->input('name');{
            
        }

    }
    
}
    

