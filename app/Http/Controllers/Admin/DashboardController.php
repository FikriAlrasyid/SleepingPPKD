<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Reservation;
use App\Models\User;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // --- BAGIAN 1: DATA KARTU STATISTIK ---
        // Pendapatan riil = total tagihan (kamar + laundry + denda) dari booking
        // yang SUDAH dibayar (lunas) dan check-out bulan ini. Ini mencakup walk-in
        // maupun tamu hasil reservasi online, sesuai praktik hotel.
        $paidBookings = Booking::with(['charges', 'laundryRequests'])
            ->where('payment_status', Booking::PAYMENT_PAID)
            ->whereMonth('check_out_at', now()->month)
            ->whereYear('check_out_at', now()->year)
            ->get();
        $totalRevenueThisMonth = $paidBookings->sum(fn ($b) => $b->grand_total);

        $newBookingsToday = Reservation::whereDate('created_at', today())->count();
        $newCustomersThisMonth = User::where('role', 'user')->whereMonth('created_at', now()->month)->count();

        // Okupansi kamar (KPI utama hotel): kamar terisi / total kamar.
        $totalRooms    = Room::count();
        $occupiedRooms = Room::where('status', Room::STATUS_OCCUPIED)->count();
        $occupancyRate = $totalRooms > 0 ? round($occupiedRooms / $totalRooms * 100) : 0;

        $latestBookings = Reservation::with(['user', 'room'])->latest()->take(5)->get();

        // --- BAGIAN 2: GRAFIK TIPE KAMAR TERPOPULER (dikelompokkan per TIPE) ---
        $popularRoomsData = Reservation::join('rooms', 'reservations.room_id', '=', 'rooms.id')
            ->select('rooms.type', DB::raw('count(*) as total_bookings'))
            ->groupBy('rooms.type')
            ->orderByDesc('total_bookings')
            ->take(5)
            ->get();

        $popularRoomsChartLabels = $popularRoomsData->pluck('type');
        $popularRoomsChartData = $popularRoomsData->pluck('total_bookings');

        // --- BAGIAN 3: DATA GRAFIK TREN RESERVASI HARIAN (7 HARI TERAKHIR) ---
        $dailyReservationsData = Reservation::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('count(*) as count')
        )
            ->where('created_at', '>=', now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        $dailyChartLabels = $dailyReservationsData->map(fn($item) => Carbon::parse($item->date)->format('d M'));
        $dailyChartData = $dailyReservationsData->map(fn($item) => $item->count);

        // --- BAGIAN 4: MENGIRIM SEMUA DATA KE VIEW ---
        return view('admin.dashboard', [
            'totalRevenueThisMonth' => $totalRevenueThisMonth,
            'newBookingsToday' => $newBookingsToday,
            'newCustomersThisMonth' => $newCustomersThisMonth,
            'totalRooms' => $totalRooms,
            'occupiedRooms' => $occupiedRooms,
            'occupancyRate' => $occupancyRate,
            'latestBookings' => $latestBookings,
            'popularRoomsChartLabels' => $popularRoomsChartLabels,
            'popularRoomsChartData' => $popularRoomsChartData,
            'dailyChartLabels' => $dailyChartLabels,
            'dailyChartData' => $dailyChartData,
        ]);
    }
}
