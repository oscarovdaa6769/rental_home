<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Properties extends Model
{
    protected $fillable = [
        'property',
        'name',
        'description',
        'size',
        'location',
        'price',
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
