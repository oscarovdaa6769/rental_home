<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'id',
        'lease_id',
        'payment_date',
        'payment_method',
        'amount',
        'status',
    ];

    public function lease()
    {
        return $this->belongsTo(Lease::class);
    }
}
