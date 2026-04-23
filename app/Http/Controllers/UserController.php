<?php

namespace App\Http\Controllers;

class UserController
{
    public function index()
    {
        $users = \App\Models\User::all();
        return view('admin.users', compact('users'));
    }

    public function makeAdmin($id)
    {
        $user = \App\Models\User::findOrFail($id);
        $user->role = 'admin';
        $user->save();

        return redirect()->route('admin.dashboard')->with('success', 'User promoted to admin successfully.');
    }
}
