<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Maintenance extends Model
{
    protected $fillable = [
        'property_id',
        'tenant_id',
        'description',
        'status',
        'requested_at',
        'completed_at',
    ];

    public function property()
    {
        return $this->belongsTo(Property::class);
    }
}
