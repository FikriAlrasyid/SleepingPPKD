<?php

namespace App\Http\Controllers\HouseKeeping;

use App\Http\Controllers\Controller;
use App\Models\CleaningTask;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    /**
     * Laporan harian HK: tugas pembersihan pada satu hari.
     */
    public function daily(Request $request)
    {
        $date = $request->filled('date')
            ? Carbon::parse($request->date)
            : Carbon::today();

        $tasks = CleaningTask::with(['room', 'assignee'])
            ->whereDate('created_at', $date)
            ->latest()
            ->get();

        $completed = $tasks->where('status', 'completed')->count();
        $pending   = $tasks->whereIn('status', ['pending', 'in_progress'])->count();

        return view('hk.reports.daily', compact('tasks', 'date', 'completed', 'pending'));
    }
}
