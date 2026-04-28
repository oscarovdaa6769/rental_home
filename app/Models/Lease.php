<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lease extends Model
{
    protected $fillable = [
    'tenant_id',
    'property_id',
    'start_date',
    'end_date',
    'duration',
    'monthly_rent',
    'deposit_amount', // Add this!
    'status'
];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function property()
    {
        return $this->belongsTo(Property::class);
    }
}
