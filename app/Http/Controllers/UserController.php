<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;

use function Laravel\Prompts\form;

class UserController extends Controller
{
    public function index()
{
   $users = User::all(); 
    dd($users);

    $request->validate([
        'name' => 'required',
        'email' => 'required|email',
        'message' => 'required'
    ]);
    return view('user', compact('users'));
    
}
}