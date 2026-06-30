<?php

namespace App\Http\Controllers\HouseKeeping;

use App\Http\Controllers\Controller;
use App\Models\CleaningTask;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $today = Carbon::today();

        $pendingCount      = CleaningTask::whereIn('status', ['pending', 'in_progress'])->count();
        $completedToday    = CleaningTask::where('status', 'completed')->whereDate('completed_at', $today)->count();
        $needCleaningRooms = Room::where('status', Room::STATUS_NEED_CLEANING)->count();

        $pendingTasks = CleaningTask::with(['room', 'booking'])
            ->whereIn('status', ['pending', 'in_progress'])
            ->latest()
            ->take(10)
            ->get();

        return view('hk.dashboard', [
            'pendingCount'      => $pendingCount,
            'completedToday'    => $completedToday,
            'needCleaningRooms' => $needCleaningRooms,
            'pendingTasks'      => $pendingTasks,
        ]);
    }
}
