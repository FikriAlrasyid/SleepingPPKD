<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LaundryRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'description',
        'quantity',
        'cost',
        'status',
        'notes',
        'requested_by',
        'processed_by',
        'completed_at',
    ];

    protected $casts = [
        'cost'         => 'decimal:2',
        'completed_at' => 'datetime',
    ];

    public const STATUS_REQUESTED  = 'requested';
    public const STATUS_PROCESSING = 'processing';
    public const STATUS_DONE       = 'done';

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function requestedBy()
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function processedBy()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }
}
