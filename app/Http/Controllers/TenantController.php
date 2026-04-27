<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class TenantController extends Controller
{
    public function index(Request $request)
    {
        $query = Tenant::query();

        // 1. Handle Search (Name, Email, or Phone)
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%')
                  ->orWhere('phone', 'like', '%' . $request->search . '%');
            });
        }

        // 2. Handle Status Filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $tenants = $query->latest()->get();

        // 3. Handle AJAX request (updates only the table rows)
        if ($request->has('ajax')) {
            // This returns ONLY the rows, not the whole layout
            return view('tenants._list_rows', compact('tenants'))->render();
        }

        // 4. Normal Page Load
        return view('tenant', compact('tenants'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:tenants,email',
            'phone' => 'required',
            'monthly_rent' => 'required|numeric',
            'status' => 'required',
        ]);

        $tenant = Tenant::create($validated);

        return response()->json([
            'success' => true,
            'tenant' => $tenant
        ]);
    }

    public function update(Request $request, Tenant $tenant)
    {
        $validated = $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:tenants,email,' . $tenant->id,
            'phone' => 'required',
            'monthly_rent' => 'required|numeric',
            'status' => 'required',
        ]);

        $tenant->update($validated);

        return response()->json(['success' => true]);
    }

    public function destroy(Tenant $tenant)
    {
        $tenant->delete();

        return response()->json([
            'success' => true
        ]);
    }
}