<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'booking_name', // <-- TAMBAHKAN INI
        'room_id',
        'booking_id',
        'check_in_date',
        'check_out_date',
        'total_nights',
        'total_price',
        'status',
    ];

    // Status reservasi online (disimpan sebagai string).
    public const STATUS_PENDING    = 'Pending';
    public const STATUS_CONFIRMED  = 'Confirmed';
    public const STATUS_CANCELLED  = 'Cancelled';
    public const STATUS_CHECKED_IN = 'Checked-in';

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}
