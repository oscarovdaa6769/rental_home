<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Lease extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'property_name',
        'unit',
        'start_date',
        'end_date',
        'monthly_rent',
        'deposit',
        'status',
        'notes',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date'   => 'date',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function getDaysLeftAttribute(): int
    {
        return (int) now()->diffInDays($this->end_date, false);
    }

    public function getIsExpiringSoonAttribute(): bool
    {
        $days = $this->days_left;
        return $days >= 0 && $days <= 30;
    }

    public function getIsExpiredAttribute(): bool
    {
        return $this->days_left < 0;
    }
}