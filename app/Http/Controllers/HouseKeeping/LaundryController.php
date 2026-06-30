<?php

namespace App\Http\Controllers\HouseKeeping;

use App\Http\Controllers\Controller;
use App\Models\LaundryRequest;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LaundryController extends Controller
{
    /**
     * Antrean permintaan laundry dari FO.
     */
    public function index()
    {
        $activeRequests = LaundryRequest::with(['booking.room', 'booking.customer'])
            ->whereIn('status', [LaundryRequest::STATUS_REQUESTED, LaundryRequest::STATUS_PROCESSING])
            ->latest()
            ->get();

        $doneRequests = LaundryRequest::with(['booking.room', 'booking.customer', 'processedBy'])
            ->where('status', LaundryRequest::STATUS_DONE)
            ->latest('completed_at')
            ->take(20)
            ->get();

        return view('hk.laundry.index', compact('activeRequests', 'doneRequests'));
    }

    /**
     * HK memperbarui status laundry: mulai proses -> selesai.
     */
    public function updateStatus(Request $request, LaundryRequest $laundry)
    {
        $validated = $request->validate([
            'status' => 'required|in:processing,done',
        ]);

        if ($laundry->status === LaundryRequest::STATUS_DONE) {
            return redirect()->back()->with('error', 'Permintaan laundry ini sudah selesai.');
        }

        $data = ['status' => $validated['status'], 'processed_by' => Auth::id()];

        if ($validated['status'] === LaundryRequest::STATUS_DONE) {
            $data['completed_at'] = now();
        }

        $laundry->update($data);

        if ($validated['status'] === LaundryRequest::STATUS_DONE) {
            Notification::notifyRole(
                'front_office',
                'Laundry selesai',
                'laundry',
                "Laundry kamar {$laundry->booking->room->room_number} (booking {$laundry->booking->booking_code}) sudah selesai.",
                route('staff.bookings.show', $laundry->booking_id)
            );
        }

        return redirect()->route('hk.laundry.index')->with('success', 'Status laundry diperbarui.');
    }
}
