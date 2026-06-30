<?php

namespace App\Http\Controllers\FoodBeverage;

use App\Http\Controllers\Controller;
use App\Models\BookingBreakfast;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BreakfastController extends Controller
{
    /**
     * Daftar pesanan breakfast.
     * - Tanpa filter tanggal: tampilkan semua pesanan yang belum disiapkan
     *   (termasuk untuk tanggal mendatang) agar tim dapur melihat antrean penuh.
     * - Dengan filter tanggal: tampilkan pesanan pada tanggal tersebut.
     */
    public function index(Request $request)
    {
        $date = $request->filled('date') ? Carbon::parse($request->date) : null;

        $breakfasts = BookingBreakfast::with(['booking.customer', 'booking.room'])
            ->when($date, fn ($q) => $q->whereDate('breakfast_date', $date->toDateString()))
            ->orderByRaw("FIELD(status, 'pending', 'prepared')")
            ->orderBy('breakfast_date')
            ->get();

        return view('fb.breakfast.index', [
            'breakfasts' => $breakfasts,
            'date'       => $date,
        ]);
    }

    /**
     * Tandai breakfast sudah disiapkan.
     */
    public function prepare(BookingBreakfast $breakfast)
    {
        if ($breakfast->status === 'prepared') {
            return redirect()->back()->with('error', 'Breakfast ini sudah disiapkan.');
        }

        $breakfast->update([
            'status'      => 'prepared',
            'prepared_by' => Auth::id(),
            'prepared_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Breakfast berhasil ditandai sudah disiapkan.');
    }
}
