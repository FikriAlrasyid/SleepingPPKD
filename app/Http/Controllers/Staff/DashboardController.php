<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Booking;
use App\Models\Room;
use App\Models\Reservation;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $today = Carbon::today();

        // Statistik operasional walk-in (Booking)
        $checkInsTodayCount  = Booking::whereDate('check_in_at', $today)->count();
        $checkOutsTodayCount = Booking::whereDate('check_out_at', $today)->count();
        $occupiedRoomsCount  = Room::where('status', Room::STATUS_OCCUPIED)->count();
        $availableRoomsCount = Room::where('status', Room::STATUS_AVAILABLE)->count();

        // Reservasi online yang masih menunggu konfirmasi
        $pendingReservationsCount = Reservation::whereIn('status', ['Pending', 'Menunggu Konfirmasi'])->count();

        // Booking aktif (sedang menginap)
        $activeBookings = Booking::with(['customer', 'room'])
            ->where('status', 'checked_in')
            ->latest('check_in_at')
            ->take(10)
            ->get();

        return view('staff.dashboard', [
            'checkInsTodayCount'       => $checkInsTodayCount,
            'checkOutsTodayCount'      => $checkOutsTodayCount,
            'occupiedRoomsCount'       => $occupiedRoomsCount,
            'availableRoomsCount'      => $availableRoomsCount,
            'pendingReservationsCount' => $pendingReservationsCount,
            'activeBookings'           => $activeBookings,
        ]);
    }
}
