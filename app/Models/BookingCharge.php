<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookingCharge extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'type',
        'label',
        'amount',
        'notes',
        'recorded_by',
        'source',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    public const TYPE_LATE_CHECKOUT = 'late_checkout';
    public const TYPE_SMOKING       = 'smoking';
    public const TYPE_DAMAGE        = 'damage';
    public const TYPE_OTHER         = 'other';

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function recordedBy()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
