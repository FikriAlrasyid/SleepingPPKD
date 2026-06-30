<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_code',
        'customer_id',
        'room_id',
        'user_id',
        'check_in_date',
        'check_out_date',
        'check_in_at',
        'check_out_at',
        'checkout_initiated_at',
        'total_nights',
        'total_price',
        'total_charges',
        'include_breakfast',
        'status',
        'payment_status',
        'notes',
        'signature',
        'signed_at',
    ];

    protected $casts = [
        'check_in_date'  => 'date',
        'check_out_date' => 'date',
        'check_in_at'    => 'datetime',
        'check_out_at'   => 'datetime',
        'checkout_initiated_at' => 'datetime',
        'signed_at'      => 'datetime',
        'total_price'    => 'decimal:2',
        'total_charges'  => 'decimal:2',
        'include_breakfast' => 'boolean',
    ];

    public const STATUS_CHECKED_IN      = 'checked_in';
    public const STATUS_AWAITING_CHECKOUT = 'awaiting_checkout'; // FO mulai checkout, menunggu inspeksi HK
    public const STATUS_CHECKED_OUT     = 'checked_out';

    public const PAYMENT_UNPAID = 'unpaid';
    public const PAYMENT_PAID   = 'paid';

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function breakfasts()
    {
        return $this->hasMany(BookingBreakfast::class);
    }

    public function cleaningTasks()
    {
        return $this->hasMany(CleaningTask::class);
    }

    public function charges()
    {
        return $this->hasMany(BookingCharge::class);
    }

    public function laundryRequests()
    {
        return $this->hasMany(LaundryRequest::class);
    }

    /**
     * Total denda dari semua charge yang tercatat untuk booking ini.
     */
    public function getTotalChargesAmountAttribute(): float
    {
        // Pakai nilai yang sudah dimuat bila ada (hindari query ganda), jika tidak hitung dari relasi.
        if ($this->relationLoaded('charges')) {
            return (float) $this->charges->sum('amount');
        }

        return (float) $this->charges()->sum('amount');
    }

    /**
     * Total biaya layanan laundry untuk booking ini.
     */
    public function getTotalLaundryAmountAttribute(): float
    {
        if ($this->relationLoaded('laundryRequests')) {
            return (float) $this->laundryRequests->sum('cost');
        }

        return (float) $this->laundryRequests()->sum('cost');
    }

    /**
     * Total akhir yang harus dibayar tamu: harga kamar + seluruh denda + layanan laundry.
     */
    public function getGrandTotalAttribute(): float
    {
        return (float) $this->total_price + $this->total_charges_amount + $this->total_laundry_amount;
    }
}
