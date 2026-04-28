<?php

namespace App\Http\Controllers;

use App\Models\Lease;
use App\Models\Property;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class LeaseController extends Controller
{
    public function index()
    {
        $tenants = Tenant::all();
        $properties = Property::all();
        $leases = Lease::all();
        return view('lease', compact('leases', 'tenants', 'properties'));
    }
    public function store(Request $request)
{
    $validated = $request->validate([
        'tenant_id'      => 'required|exists:tenants,id',
        'property_id'    => 'required|exists:properties,id',
        'start_date'     => 'required|date',
        'end_date'       => 'required|date|after:start_date',
        'rent_amount'    => 'required|numeric', // Changed from monthly_rent to rent_amount
        'deposit_amount' => 'nullable|numeric',
        'status'         => 'required|in:active,inactive',
    ]);

    // Manually map rent_amount to monthly_rent column
    Lease::create([
        'tenant_id'      => $validated['tenant_id'],
        'property_id'    => $validated['property_id'],
        'start_date'     => $validated['start_date'],
        'end_date'       => $validated['end_date'],
        'monthly_rent'   => $validated['rent_amount'], // HTML name -> DB name
        'status'         => $validated['status'],
        'duration'       => 12, // Optional: default value or calculation
    ]);

    return redirect('/lease')->with('success', 'Lease created successfully!');
}
}
