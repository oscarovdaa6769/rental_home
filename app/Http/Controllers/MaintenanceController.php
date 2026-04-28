<?php

namespace App\Http\Controllers;

use App\Models\Maintenance;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class MaintenanceController extends Controller
{
    public function index()
    {
        $maintenances = Maintenance::all();

        $properties = Property::all();

        return view('maintenance', compact('properties', 'maintenances'));
    }

    public function store(Request $request){
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'title' => 'required',
            'description' => 'required',
            'priority' => 'required|in:low,medium,high',
            'cost' => 'required|numeric',
            'status' => 'required|in:pending,in_progress,completed',
        ]);

        Maintenance::create($validated);

        return redirect('/maintenance')->with('success', 'Maintenance request created successfully!');}
}
