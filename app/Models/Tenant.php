<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tenant extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
    ];

    public function leases()
    {
        return $this->hasMany(Lease::class);
    }

    public function maintenances()
    {
        return $this->hasMany(Maintenance::class);
    }
}
