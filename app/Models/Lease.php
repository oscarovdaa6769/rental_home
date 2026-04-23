<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Properties;
use App\Models\Tenants;



class Lease extends Model
{
    protected $fillable = [
        'id',
        'property_id',
        'tenant_id',
        'start_date',
        'end_date',
        'rent_amount',
        'status',
    ];

    public function property()
    {
        return $this->belongsTo(Properties::class);
    }

    public function tenant()
    {
        return $this->belongsTo(Tenants::class);
    }
}