<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RentsController extends Controller
{
    public function showForm()
    {
        return view('contact');
    }

   public function submitForm(Request $request)
{
    $request->validate([
        'name' => 'required',
        'email' => 'required|email',
        'message' => 'required'
    ]);
    
    // Example (no DB yet)

    return redirect('/contact')->with('success', 'Form submitted!');
}
}