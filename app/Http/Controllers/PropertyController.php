<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class PropertyController extends Controller
{
    public function index()
    {
        $properties = Property::all();
        
        return view('property', compact('properties'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'type' => 'required',
            'address' => 'required',
            'price' => 'required|numeric',
            'description' => 'nullable',
        ]);

        Property::create([
            'name' => $request->name,
            'type' => $request->type,
            'address' => $request->address,
            'price' => $request->price,
            'description' => $request->description,
        ]);

        return redirect('/properties')->with('success', 'Property added successfully!');
    }
}
