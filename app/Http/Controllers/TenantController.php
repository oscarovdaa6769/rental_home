<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class TenantController extends Controller
{
    public function index()
    {
        $tenants = Tenant::all();

        $properties = Property::all();

        return view('tenant', compact('tenants', 'properties'));
    }

    public function store(Request $request){
$validated = $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'property_id' => 'required|exists:properties,id',
        ]);

        Tenant::create($validated);

        return redirect('/tenant')->with('success', 'Tenant created successfully!');
    }
}
