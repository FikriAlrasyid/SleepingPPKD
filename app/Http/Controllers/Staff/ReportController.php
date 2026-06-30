<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    /**
     * Laporan harian FO: aktivitas check-in / check-out pada satu hari.
     */
    public function daily(Request $request)
    {
        $date = $request->filled('date')
            ? Carbon::parse($request->date)
            : Carbon::today();

        $checkIns = Booking::with(['customer', 'room'])
            ->whereDate('check_in_at', $date)
            ->latest('check_in_at')
            ->get();

        $checkOuts = Booking::with(['customer', 'room'])
            ->whereDate('check_out_at', $date)
            ->latest('check_out_at')
            ->get();

        $revenueToday = $checkIns->sum('total_price');

        return view('staff.reports.daily', compact('checkIns', 'checkOuts', 'date', 'revenueToday'));
    }
}
