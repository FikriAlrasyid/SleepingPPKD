<?php

namespace App\Http\Controllers\FoodBeverage;

use App\Http\Controllers\Controller;
use App\Models\BookingBreakfast;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    /**
     * Laporan harian F&B: pesanan breakfast pada satu hari.
     */
    public function daily(Request $request)
    {
        $date = $request->filled('date')
            ? Carbon::parse($request->date)
            : Carbon::today();

        $breakfasts = BookingBreakfast::with(['booking.customer', 'booking.room', 'preparedBy'])
            ->whereDate('breakfast_date', $date)
            ->orderBy('status')
            ->get();

        $prepared = $breakfasts->where('status', 'prepared')->count();
        $pending  = $breakfasts->where('status', 'pending')->count();

        return view('fb.reports.daily', compact('breakfasts', 'date', 'prepared', 'pending'));
    }
}
