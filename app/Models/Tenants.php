<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tenants extends Model
{
    protected $fillable = [
        'id',
        'name',
        'phone',
        'email',
        'national_id',
    ];
    protected $casts = [
        'lease_start'  => 'date',
        'lease_end'    => 'date',
        'monthly_rent' => 'decimal:2',
        'deposit'      => 'decimal:2',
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
