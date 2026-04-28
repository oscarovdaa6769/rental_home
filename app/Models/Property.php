<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    protected $fillable = [
        'name',
        'type',
        'address',
        'price',
        'description',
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
    public function tenants()
    {
        return $this->hasMany(Tenant::class);
    }
}
