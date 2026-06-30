<?php

namespace App\Http\Controllers\FoodBeverage;

use App\Http\Controllers\Controller;
use App\Models\BookingBreakfast;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $today = Carbon::today();

        $pendingToday   = BookingBreakfast::whereDate('breakfast_date', $today)->where('status', 'pending')->count();
        $preparedToday  = BookingBreakfast::whereDate('breakfast_date', $today)->where('status', 'prepared')->count();
        $totalToday     = BookingBreakfast::whereDate('breakfast_date', $today)->count();

        // Semua pesanan yang belum disiapkan (termasuk untuk tanggal mendatang),
        // agar pesanan breakfast tidak "hilang" hanya karena bukan hari ini.
        $pendingUpcoming = BookingBreakfast::whereDate('breakfast_date', '>=', $today)
            ->where('status', 'pending')
            ->count();

        $upcomingBreakfasts = BookingBreakfast::with(['booking.customer', 'booking.room'])
            ->whereDate('breakfast_date', '>=', $today)
            ->where('status', 'pending')
            ->orderBy('breakfast_date')
            ->take(15)
            ->get();

        return view('fb.dashboard', [
            'pendingToday'        => $pendingToday,
            'preparedToday'       => $preparedToday,
            'totalToday'          => $totalToday,
            'pendingUpcoming'     => $pendingUpcoming,
            'upcomingBreakfasts'  => $upcomingBreakfasts,
        ]);
    }
}
