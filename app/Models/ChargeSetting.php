<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChargeSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'label',
        'category',
        'amount',
        'unit',
        'description',
        'is_active',
    ];

    protected $casts = [
        'amount'    => 'decimal:2',
        'is_active' => 'boolean',
    ];

    // Kunci tetap untuk pengaturan yang dipakai logika denda.
    public const KEY_LATE_CHECKOUT   = 'late_checkout_per_hour';
    public const KEY_SMOKING_FINE    = 'smoking_fine';
    public const KEY_CHECKOUT_HOUR   = 'checkout_hour'; // jam batas checkout standar (mis. 12)
    public const KEY_GRACE_MINUTES   = 'late_grace_minutes';

    /**
     * Ambil nilai sebuah pengaturan berdasarkan key (dengan fallback default).
     */
    public static function value(string $key, float $default = 0): float
    {
        $setting = static::where('key', $key)->where('is_active', true)->first();

        return $setting ? (float) $setting->amount : $default;
    }
}
