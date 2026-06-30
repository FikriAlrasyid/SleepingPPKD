<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingBreakfast;
use App\Models\CleaningTask;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AdminReportController extends Controller
{
    /**
     * Laporan Front Office: aktivitas check-in / check-out.
     */
    public function fo(Request $request)
    {
        [$from, $to] = $this->resolveRange($request);

        $bookings = Booking::with(['customer', 'room'])
            ->whereBetween('check_in_at', [$from, $to])
            ->latest('check_in_at')
            ->get();

        $totalRevenue   = $bookings->sum('total_price');
        $totalCheckIns  = $bookings->count();
        $totalCheckOuts = Booking::whereBetween('check_out_at', [$from, $to])->count();

        return view('admin.reports.fo', compact('bookings', 'from', 'to', 'totalRevenue', 'totalCheckIns', 'totalCheckOuts'));
    }

    /**
     * Laporan House Keeping: tugas pembersihan.
     */
    public function hk(Request $request)
    {
        [$from, $to] = $this->resolveRange($request);

        $tasks = CleaningTask::with(['room', 'assignee'])
            ->whereBetween('created_at', [$from, $to])
            ->latest()
            ->get();

        $totalTasks     = $tasks->count();
        $completedTasks = $tasks->where('status', 'completed')->count();
        $pendingTasks   = $tasks->whereIn('status', ['pending', 'in_progress'])->count();

        return view('admin.reports.hk', compact('tasks', 'from', 'to', 'totalTasks', 'completedTasks', 'pendingTasks'));
    }

    /**
     * Laporan F&B: pesanan breakfast.
     */
    public function fb(Request $request)
    {
        [$from, $to] = $this->resolveRange($request);

        $breakfasts = BookingBreakfast::with(['booking.customer', 'booking.room'])
            ->whereBetween('breakfast_date', [$from->toDateString(), $to->toDateString()])
            ->orderBy('breakfast_date', 'desc')
            ->get();

        $totalBreakfasts = $breakfasts->count();
        $preparedCount   = $breakfasts->where('status', 'prepared')->count();
        $pendingCount    = $breakfasts->where('status', 'pending')->count();

        return view('admin.reports.fb', compact('breakfasts', 'from', 'to', 'totalBreakfasts', 'preparedCount', 'pendingCount'));
    }

    /**
     * Tentukan rentang tanggal dari request (default: bulan ini).
     *
     * @return array{0: Carbon, 1: Carbon}
     */
    private function resolveRange(Request $request): array
    {
        $from = $request->filled('from')
            ? Carbon::parse($request->from)->startOfDay()
            : Carbon::now()->startOfMonth();

        $to = $request->filled('to')
            ? Carbon::parse($request->to)->endOfDay()
            : Carbon::now()->endOfDay();

        return [$from, $to];
    }
}
