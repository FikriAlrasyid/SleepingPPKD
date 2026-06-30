<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'type',
        'title',
        'message',
        'link',
        'is_read',
    ];

    protected $casts = [
        'is_read' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Kirim notifikasi ke semua user dengan role tertentu.
     */
    public static function notifyRole(string $role, string $title, string $type = 'info', ?string $message = null, ?string $link = null): void
    {
        $userIds = User::where('role', $role)->pluck('id');

        foreach ($userIds as $userId) {
            self::create([
                'user_id' => $userId,
                'type'    => $type,
                'title'   => $title,
                'message' => $message,
                'link'    => $link,
            ]);
        }
    }
}
