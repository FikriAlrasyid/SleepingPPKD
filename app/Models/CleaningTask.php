<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CleaningTask extends Model
{
    use HasFactory;

    protected $fillable = [
        'room_id',
        'booking_id',
        'assigned_to',
        'status',
        'inspection_done',
        'smoking_detected',
        'damage_found',
        'damage_amount',
        'inspection_notes',
        'inspected_at',
        'inspected_by',
        'started_at',
        'completed_at',
    ];

    protected $casts = [
        'inspection_done'  => 'boolean',
        'smoking_detected' => 'boolean',
        'damage_found'     => 'boolean',
        'damage_amount'    => 'decimal:2',
        'inspected_at'     => 'datetime',
        'started_at'       => 'datetime',
        'completed_at'     => 'datetime',
    ];

    public const STATUS_PENDING     = 'pending';
    public const STATUS_INSPECTED   = 'inspected';   // sudah diperiksa HK, menunggu finalisasi FO
    public const STATUS_IN_PROGRESS = 'in_progress';
    public const STATUS_COMPLETED   = 'completed';

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function inspector()
    {
        return $this->belongsTo(User::class, 'inspected_by');
    }
}
