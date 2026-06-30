<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingBreakfast;
use App\Models\Customer;
use App\Models\Notification;
use App\Models\Reservation;         // Import model Reservation
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator; // Untuk validasi
use Illuminate\Support\Str;
use Carbon\Carbon; // Import Carbon
class ReservationController extends Controller
{
    /**
     * Display a listing of all reservations for staff.
     */
    public function index(Request $request) // Pastikan Request $request ada di sini
    {
        $statuses = ['Pending', 'Confirmed', 'Cancelled'];
        $selectedStatus = $request->query('status');

        // Ambil input tanggal
        $dateFrom = $request->query('date_from');
        $dateTo = $request->query('date_to');

        $reservationsQuery = Reservation::with(['user', 'room']);

        // Terapkan filter status jika ada dan valid
        if (in_array($selectedStatus, $statuses)) {
            $reservationsQuery->where('status', $selectedStatus);
        }

        // Terapkan filter tanggal jika kedua tanggal diisi
        if ($dateFrom && $dateTo) {
            try {
                $validDateFrom = Carbon::createFromFormat('Y-m-d', $dateFrom)->startOfDay();
                $validDateTo = Carbon::createFromFormat('Y-m-d', $dateTo)->endOfDay();

                if ($validDateTo->gte($validDateFrom)) { // Pastikan tanggal_sampai >= tanggal_dari
                    $reservationsQuery->whereBetween('check_in_date', [$validDateFrom, $validDateTo]);
                }
            } catch (\Exception $e) {
                // Abaikan filter tanggal jika format tidak valid
            }
        }

        $reservations = $reservationsQuery->orderBy('created_at', 'desc')
            ->paginate(15)
            ->withQueryString(); // Penting agar semua parameter filter terbawa di pagination

        return view('staff.reservations.index', [
            'reservations' => $reservations,
            'statuses' => $statuses,
            'selectedStatus' => $selectedStatus,
            'dateFrom' => $dateFrom, // Kirim tanggal filter ke view
            'dateTo' => $dateTo,     // Kirim tanggal filter ke view
        ]);
    }
    /**
     * Update the status of the specified reservation.
     */
    public function updateStatus(Request $request, Reservation $reservation) // $reservation di-inject via Route Model Binding
    {
        // 1. Validasi input status baru
        $validator = Validator::make($request->all(), [
            'status' => 'required|string|in:Pending,Confirmed,Cancelled', // Sesuaikan dengan daftar status valid Anda
        ], [
            'status.required' => 'Status baru wajib dipilih.',
            'status.in' => 'Pilihan status tidak valid.',
        ]);

        if ($validator->fails()) {
            return redirect()->route('staff.reservations.index')
                ->with('error', 'Gagal memperbarui status: ' . $validator->errors()->first())
                ->withInput(); // Jika perlu input dipertahankan (meskipun di sini tidak banyak)
        }

        // 2. Update status reservasi
        try {
            $oldStatus = $reservation->status;
            $newStatus = $request->input('status');

            // Reservasi yang sudah di-check-in tidak boleh diubah statusnya lagi:
            // tamu sudah jadi Booking dan sedang/' selesai menginap.
            if ($reservation->status === Reservation::STATUS_CHECKED_IN) {
                return redirect()->route('staff.reservations.index')
                    ->with('error', 'Reservasi ini sudah di-check-in dan tidak dapat diubah statusnya.');
            }

            $reservation->status = $newStatus;
            $reservation->save();

            return redirect()->route('staff.reservations.index')
                ->with('success', 'Status reservasi ID ' . $reservation->id . ' berhasil diperbarui dari "' . $oldStatus . '" menjadi "' . $newStatus . '".');
        } catch (\Exception $e) {
            \Log::error('Error updating reservation status: ' . $e->getMessage() . ' for reservation ID: ' . $reservation->id);
            return redirect()->route('staff.reservations.index')
                ->with('error', 'Terjadi kesalahan saat memperbarui status reservasi.');
        }
    }
    /**
     * Display the specified reservation detail for staff.
     *
     * @param  \App\Models\Reservation  $reservation
     * @return \Illuminate\View\View
     */
    public function show(Reservation $reservation)
    {
        // Eager load relasi user dan room untuk memastikan data tersedia di view
        $reservation->load(['user', 'room', 'booking']);

        return view('staff.reservations.show', compact('reservation'));
    }

    /**
     * Form check-in untuk reservasi yang sudah dikonfirmasi.
     * FO memilih kamar fisik yang tersedia dari tipe yang dipesan tamu.
     */
    public function showCheckInForm(Reservation $reservation)
    {
        $reservation->load(['user', 'room']);

        if ($reservation->status !== Reservation::STATUS_CONFIRMED) {
            return redirect()->route('staff.reservations.index')
                ->with('error', 'Hanya reservasi berstatus "Dikonfirmasi" yang bisa di-check-in.');
        }

        if (! $reservation->room) {
            return redirect()->route('staff.reservations.index')
                ->with('error', 'Tipe kamar pada reservasi ini tidak ditemukan.');
        }

        // Kamar fisik bertipe sama yang berstatus tersedia.
        $availableRooms = Room::where('type', $reservation->room->type)
            ->where('status', Room::STATUS_AVAILABLE)
            ->orderBy('room_number')
            ->get();

        return view('staff.reservations.checkin', compact('reservation', 'availableRooms'));
    }

    /**
     * Proses check-in: mengubah reservasi yang sudah dikonfirmasi menjadi
     * Booking (tamu menginap). FO menugaskan kamar fisik konkret.
     */
    public function checkIn(Request $request, Reservation $reservation)
    {
        if ($reservation->status === Reservation::STATUS_CHECKED_IN) {
            return redirect()->route('staff.reservations.index')
                ->with('error', 'Reservasi ini sudah di-check-in sebelumnya.');
        }

        if ($reservation->status !== Reservation::STATUS_CONFIRMED) {
            return redirect()->route('staff.reservations.index')
                ->with('error', 'Hanya reservasi berstatus "Dikonfirmasi" yang bisa di-check-in.');
        }

        $validated = $request->validate([
            'room_id'           => 'required|exists:rooms,id',
            'include_breakfast' => 'nullable|boolean',
        ], [
            'room_id.required' => 'Pilih kamar fisik untuk tamu ini.',
        ]);

        $room = Room::findOrFail($validated['room_id']);
        $reservation->loadMissing('room', 'user');

        // Kamar yang dipilih harus bertipe sama dengan yang dipesan dan masih tersedia.
        if (! $reservation->room || $room->type !== $reservation->room->type) {
            return redirect()->back()
                ->with('error', 'Kamar yang dipilih tidak sesuai dengan tipe kamar yang dipesan.');
        }

        if (! $room->isAvailable()) {
            return redirect()->back()
                ->with('error', 'Kamar tersebut sudah tidak tersedia. Silakan pilih kamar lain.');
        }

        $checkIn  = Carbon::parse($reservation->check_in_date);
        $checkOut = Carbon::parse($reservation->check_out_date);
        $nights   = max(1, (int) $reservation->total_nights ?: $checkIn->diffInDays($checkOut));
        $includeBreakfast = (bool) ($validated['include_breakfast'] ?? false);

        try {
            $booking = DB::transaction(function () use ($reservation, $room, $checkIn, $checkOut, $nights, $includeBreakfast) {
                // Cari/buat Customer dari akun User pemesan.
                $user = $reservation->user;
                $customer = Customer::firstOrCreate(
                    ['email' => $user?->email],
                    ['name' => $reservation->booking_name ?: ($user?->name ?? 'Tamu')]
                );

                $booking = Booking::create([
                    'booking_code'      => 'BK-' . strtoupper(Str::random(8)),
                    'customer_id'       => $customer->id,
                    'room_id'           => $room->id,
                    'user_id'           => Auth::id(),
                    'check_in_date'     => $checkIn->toDateString(),
                    'check_out_date'    => $checkOut->toDateString(),
                    'check_in_at'       => now(),
                    'total_nights'      => $nights,
                    'total_price'       => $room->price * $nights,
                    'include_breakfast' => $includeBreakfast,
                    'status'            => Booking::STATUS_CHECKED_IN,
                    'notes'             => 'Check-in dari reservasi online #' . $reservation->id,
                ]);

                $room->update(['status' => Room::STATUS_OCCUPIED]);

                // Tautkan reservasi ke booking & tandai sudah check-in.
                $reservation->update([
                    'booking_id' => $booking->id,
                    'status'     => Reservation::STATUS_CHECKED_IN,
                ]);

                if ($includeBreakfast) {
                    $date = $checkIn->copy();
                    for ($i = 0; $i < $nights; $i++) {
                        BookingBreakfast::create([
                            'booking_id'     => $booking->id,
                            'breakfast_date' => $date->toDateString(),
                            'status'         => 'pending',
                        ]);
                        $date->addDay();
                    }

                    Notification::notifyRole(
                        'fb',
                        'Pesanan breakfast baru',
                        'breakfast',
                        "Booking {$booking->booking_code} (Kamar {$room->room_number}) memesan breakfast untuk {$nights} hari.",
                        route('fb.breakfast.index')
                    );
                }

                return $booking;
            });
        } catch (\Throwable $e) {
            \Log::error('Gagal check-in dari reservasi: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat memproses check-in. Silakan coba lagi.');
        }

        return redirect()->route('staff.bookings.show', $booking->id)
            ->with('success', "Check-in berhasil! Tamu kini terdaftar menginap di kamar {$room->room_number}. Kode booking: {$booking->booking_code}");
    }
}
