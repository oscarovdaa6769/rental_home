<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Properties;
use App\Models\Tenants;


class Maintenance extends Model
{
    protected $fillable = [
        'id',
        'property_id',
        'tenant_id',
        'issue_description',
        'status',
        'request_date',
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
