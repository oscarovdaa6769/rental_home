<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tenant extends Model
{
    protected $fillable = [
        'name',
        'property_id',
        'email',
        'phone',
        'status',
    ];

    public function leases()
    {
        return $this->hasMany(Lease::class);
    }

    public function maintenances()
    {
        return $this->hasMany(Maintenance::class);
    }

    public function property()
    {
        return $this->belongsTo(Property::class);
    }
}
