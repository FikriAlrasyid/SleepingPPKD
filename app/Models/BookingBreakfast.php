<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookingBreakfast extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'breakfast_date',
        'status',
        'prepared_by',
        'prepared_at',
    ];

    protected $casts = [
        'breakfast_date' => 'date',
        'prepared_at'    => 'datetime',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function preparedBy()
    {
        return $this->belongsTo(User::class, 'prepared_by');
    }
}
