<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str; // TAMBAHKAN INI
use Illuminate\Support\Facades\Storage; // TAMBAHKAN INI

class Room extends Model
{
    use HasFactory;

    protected $fillable = [
        'room_number',
        'floor',
        'type',
        'price',
        'description',
        'image',
        'quantity',
        'status',
        'has_breakfast',
        'facilities',
    ];

    protected $casts = [
        'has_breakfast' => 'boolean',
    ];

    public const STATUS_AVAILABLE     = 'available';
    public const STATUS_OCCUPIED      = 'occupied';
    public const STATUS_NEED_CLEANING = 'need_cleaning';
    public const STATUS_MAINTENANCE   = 'maintenance';
    public const STATUS_RESERVED      = 'reserved';

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function cleaningTasks()
    {
        return $this->hasMany(CleaningTask::class);
    }

    public function isAvailable(): bool
    {
        return $this->status === self::STATUS_AVAILABLE;
    }

    /**
     * Jumlah unit fisik untuk tipe kamar ini. Dipakai oleh alur reservasi
     * online (yang berbasis tipe) untuk menentukan kapasitas ketersediaan,
     * mis. tipe "Kamar Single Standard" punya 25 unit.
     */
    public function getUnitsPerTypeAttribute(): int
    {
        return static::where('type', $this->type)->count();
    }

    /**
     * Slug folder untuk tipe kamar ini (mis. "Kamar Double Deluxe" -> "kamar-double-deluxe").
     * Semua kamar dengan tipe yang sama berbagi folder & foto yang sama.
     */
    public function getTypeSlugAttribute(): string
    {
        return Str::slug($this->type ?? 'kamar');
    }

    /**
     * Galeri foto untuk tipe kamar ini. Memindai folder
     * public/images/rooms/{type-slug}/ dan mengembalikan daftar URL.
     * Hasilnya konsisten: setiap kamar bertipe sama menampilkan foto yang sama.
     */
    public function getGalleryAttribute(): array
    {
        $relativeDir = 'images/rooms/' . $this->type_slug;
        $absoluteDir = public_path($relativeDir);

        $images = [];

        if (is_dir($absoluteDir)) {
            $files = glob($absoluteDir . DIRECTORY_SEPARATOR . '*.{jpg,jpeg,png,webp,JPG,JPEG,PNG,WEBP}', GLOB_BRACE) ?: [];
            sort($files); // urutan stabil berdasarkan nama file
            foreach ($files as $file) {
                $images[] = asset($relativeDir . '/' . basename($file));
            }
        }

        // Fallback: jika folder tipe belum diisi, gunakan satu gambar utama.
        if (empty($images)) {
            $images[] = $this->image_url;
        }

        return $images;
    }
    /**
     * Accessor untuk mendapatkan URL gambar yang benar.
     * Akan dipanggil dengan $room->image_url di Blade.
     */
    public function getImageUrlAttribute(): string
    {
        if ($this->image) {
            // Cek apakah ini URL absolut (dari data lama atau placeholder eksternal)
            if (Str::startsWith($this->image, ['http://', 'https://'])) {
                return $this->image;
            }
            // Jika bukan URL absolut, berarti ini adalah path relatif di storage.
            // Gunakan asset() agar URL mengikuti host+port request saat ini
            // (berfungsi baik via `php artisan serve` maupun Apache XAMPP).
            return asset('storage/' . $this->image);
        }

        // Jika tidak ada gambar, kembalikan URL placeholder default
        return 'https://placehold.co/800x450/003366/FFFFFF/png?text=No+Image+Available';
    }
}
