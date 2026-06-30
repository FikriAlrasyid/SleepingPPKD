<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany; // Pastikan ini ada atau tambahkan

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // 'user', 'staff', 'admin'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    public function reservations(): HasMany // Tambahkan tipe return HasMany
    {
        return $this->hasMany(Reservation::class, 'user_id', 'id');
        // Parameter kedua ('user_id') adalah foreign key di tabel reservations
        // Parameter ketiga ('id') adalah local key di tabel users
        // Jika Anda mengikuti konvensi Laravel (user_id di tabel reservations),
        // maka cukup: return $this->hasMany(Reservation::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function appNotifications(): HasMany
    {
        return $this->hasMany(Notification::class)->latest();
    }

    /**
     * Daftar role staf operasional (bukan customer / superadmin).
     */
    public const STAFF_ROLES = ['front_office', 'house_keeping', 'fb'];

    /**
     * Label role yang ramah dibaca untuk ditampilkan di UI.
     */
    public static function roleLabels(): array
    {
        return [
            'user'          => 'Pengguna',
            'front_office'  => 'Front Office',
            'house_keeping' => 'House Keeping',
            'fb'            => 'Food & Beverage',
            'superadmin'    => 'Super Admin',
        ];
    }

    public function getRoleLabelAttribute(): string
    {
        return static::roleLabels()[$this->role] ?? ucfirst(str_replace('_', ' ', $this->role));
    }

    /**
     * Get the dashboard URL based on the user's role.
     */
    public function dashboardUrl(): string
    {
        return match ($this->role) {
            'superadmin'    => route('admin.dashboard'),
            'front_office'  => route('staff.dashboard'),
            'house_keeping' => route('hk.dashboard'),
            'fb'            => route('fb.dashboard'),
            'user'          => route('user.dashboard'),
            default         => '/',
        };
    }
}
