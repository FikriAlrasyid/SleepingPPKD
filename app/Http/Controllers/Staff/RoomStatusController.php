<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\Reservation;
use Carbon\Carbon;
use Illuminate\Http\Request;

class RoomStatusController extends Controller
{
    /**
     * Menampilkan halaman status kamar.
     */
    public function index()
    {
        // Agregasi kamar berdasarkan tipe untuk menampilkan status per tipe kamar secara kumulatif
        $rooms = Room::select('type', 'price')
            ->selectRaw('COUNT(*) as quantity')
            ->selectRaw('SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as in_use_count', [Room::STATUS_OCCUPIED])
            ->selectRaw('SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as available_count', [Room::STATUS_AVAILABLE])
            ->groupBy('type', 'price')
            ->orderBy('price', 'asc')
            ->get();

        // Kirim data ke view
        return view('staff.room-status.index', [
            'rooms' => $rooms,
        ]);
    }
}
