<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\Reservation;
use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Http\Request;

class RoomAvailabilityController extends Controller
{
    public function check(Request $request, Room $room)
    {
        $validated = $request->validate([
            'check_in_date' => 'required|date|after_or_equal:today',
            'check_out_date' => 'required|date|after:check_in_date',
        ]);

        $checkInDate = Carbon::parse($validated['check_in_date']);
        $checkOutDate = Carbon::parse($validated['check_out_date']);

        $roomIds = Room::where('type', $room->type)->pluck('id');

        // Hitung reservasi aktif bertipe sama yang tumpang tindih
        $conflictingReservations = Reservation::whereIn('room_id', $roomIds)
            ->whereIn('status', [Reservation::STATUS_PENDING, Reservation::STATUS_CONFIRMED])
            ->where('check_in_date', '<', $checkOutDate->toDateString())
            ->where('check_out_date', '>', $checkInDate->toDateString())
            ->count();

        // Hitung walk-in/booking aktif bertipe sama yang tumpang tindih
        $conflictingBookings = Booking::whereIn('room_id', $roomIds)
            ->whereIn('status', [Booking::STATUS_CHECKED_IN, Booking::STATUS_AWAITING_CHECKOUT])
            ->where('check_in_date', '<', $checkOutDate->toDateString())
            ->where('check_out_date', '>', $checkInDate->toDateString())
            ->count();

        $availableUnits = $room->units_per_type - ($conflictingReservations + $conflictingBookings);

        return response()->json([
            'available_units' => $availableUnits < 0 ? 0 : $availableUnits,
        ]);
    }
}
