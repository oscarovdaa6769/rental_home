<?php

namespace App\Http\Controllers;

use App\Models\Lease;
use Illuminate\Http\Request;

class LeaseController extends LeaseController
{
    public function index()
    {
        // Fetch all leases. We use 'with' to get tenant names efficiently.
        $leases = Lease::with('tenant')->latest()->get();

        // Calculate expiring count (Leases ending in the next 30 days)
        $expiringCount = Lease::where('status', 'active')
            ->where('end_date', '<=', now()->addDays(30))
            ->count();

        // The view name must match your file name (lease.blade.php)
        return view('lease', compact('leases', 'expiringCount'));
    }
}