<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Maintenance extends Model
{
    protected $fillable = [
        'property_id',
        'title',
        'description',
        'priority',
        'cost',
        'status',
    ];

    public function property()
    {
        return $this->belongsTo(Property::class);
    }
}
