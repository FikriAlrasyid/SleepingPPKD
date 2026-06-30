<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingBreakfast;
use App\Models\BookingCharge;
use App\Models\ChargeSetting;
use App\Models\CleaningTask;
use App\Models\Customer;
use App\Models\LaundryRequest;
use App\Models\Notification;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    /**
     * Daftar booking aktif (untuk check-out) dan riwayat.
     */
    public function index(Request $request)
    {
        $bookings = Booking::with(['customer', 'room'])
            ->latest()
            ->paginate(15);

        return view('staff.bookings.index', compact('bookings'));
    }

    /**
     * Form walk-in check-in.
     */
    public function create()
    {
        $availableRooms = Room::where('status', Room::STATUS_AVAILABLE)
            ->orderBy('room_number')
            ->get();

        $customers = Customer::orderBy('name')->get();

        return view('staff.bookings.create', compact('availableRooms', 'customers'));
    }

    /**
     * Proses check-in walk-in.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id'       => 'nullable|exists:customers,id',
            'customer_name'     => 'required_without:customer_id|nullable|string|max:255',
            'identity_number'   => 'nullable|string|max:100',
            'phone'             => 'nullable|string|max:50',
            'room_id'           => 'required|exists:rooms,id',
            'check_in_date'     => 'required|date',
            'check_out_date'    => 'required|date|after:check_in_date',
            'include_breakfast' => 'nullable|boolean',
            'notes'             => 'nullable|string',
        ], [
            'customer_name.required_without' => 'Nama customer wajib diisi jika tidak memilih customer yang sudah ada.',
            'room_id.required'      => 'Kamar wajib dipilih.',
            'check_out_date.after'  => 'Tanggal check-out harus setelah tanggal check-in.',
        ]);

        $room = Room::findOrFail($validated['room_id']);

        if (! $room->isAvailable()) {
            return redirect()->back()
                ->with('error', 'Kamar tersebut sudah tidak tersedia. Silakan pilih kamar lain.')
                ->withInput();
        }

        $checkIn  = Carbon::parse($validated['check_in_date']);
        $checkOut = Carbon::parse($validated['check_out_date']);
        $nights   = max(1, $checkIn->diffInDays($checkOut));
        $includeBreakfast = (bool) ($validated['include_breakfast'] ?? false);

        try {
            $booking = DB::transaction(function () use ($validated, $room, $checkIn, $checkOut, $nights, $includeBreakfast) {
                // Tentukan customer: gunakan yang dipilih atau buat baru.
                if (! empty($validated['customer_id'])) {
                    $customer = Customer::findOrFail($validated['customer_id']);
                } else {
                    $customer = Customer::create([
                        'name'            => $validated['customer_name'],
                        'identity_number' => $validated['identity_number'] ?? null,
                        'phone'           => $validated['phone'] ?? null,
                    ]);
                }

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
                    'status'            => 'checked_in',
                    'notes'             => $validated['notes'] ?? null,
                ]);

                // Kamar menjadi terisi.
                $room->update(['status' => Room::STATUS_OCCUPIED]);

                // Jika include breakfast -> buat data per malam + notifikasi ke F&B.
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
            \Log::error('Gagal check-in: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat memproses check-in. Silakan coba lagi.')
                ->withInput();
        }

        return redirect()->route('staff.bookings.show', $booking->id)
            ->with('success', 'Check-in berhasil! Kode booking: ' . $booking->booking_code);
    }

    /**
     * Detail booking (termasuk form tanda tangan digital).
     */
    public function show(Booking $booking)
    {
        $booking->load(['customer', 'room', 'breakfasts', 'charges.recordedBy', 'cleaningTasks', 'laundryRequests.processedBy']);

        return view('staff.bookings.show', compact('booking'));
    }

    /**
     * Simpan tanda tangan digital tamu (dikirim sebagai data URL base64 PNG).
     * Direkam saat check-in agar tidak perlu meminta ulang saat check-out.
     */
    public function saveSignature(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'signature' => ['required', 'string', 'regex:/^data:image\/png;base64,/'],
        ], [
            'signature.required' => 'Tanda tangan kosong.',
            'signature.regex'    => 'Format tanda tangan tidak valid.',
        ]);

        $booking->update([
            'signature' => $validated['signature'],
            'signed_at' => now(),
        ]);

        return response()->json([
            'success'   => true,
            'message'   => 'Tanda tangan tersimpan.',
            'signed_at' => $booking->signed_at->format('d M Y H:i'),
        ]);
    }

    /**
     * Struk pembayaran (receipt) setelah tamu check-out.
     */
    public function receipt(Booking $booking)
    {
        if ($booking->status !== Booking::STATUS_CHECKED_OUT) {
            return redirect()->route('staff.bookings.show', $booking->id)
                ->with('error', 'Struk hanya tersedia setelah tamu check-out.');
        }

        $booking->load(['customer', 'room', 'charges', 'laundryRequests', 'user']);

        return view('staff.bookings.receipt', compact('booking'));
    }

    /**
     * FO mencatat permintaan layanan laundry tamu lalu mengirimnya ke Housekeeping.
     * Biaya laundry otomatis masuk ke tagihan tamu.
     */
    public function storeLaundry(Request $request, Booking $booking)
    {
        if ($booking->status === Booking::STATUS_CHECKED_OUT) {
            return redirect()->back()->with('error', 'Tidak bisa menambah layanan pada booking yang sudah selesai.');
        }

        $validated = $request->validate([
            'description' => 'required|string|max:255',
            'quantity'    => 'required|integer|min:1',
            'cost'        => 'required|numeric|min:0',
            'notes'       => 'nullable|string|max:500',
        ], [
            'description.required' => 'Deskripsi cucian wajib diisi (mis. 3 kemeja, 2 celana).',
            'quantity.required'    => 'Jumlah item wajib diisi.',
            'cost.required'        => 'Biaya laundry wajib diisi.',
        ]);

        $laundry = LaundryRequest::create([
            'booking_id'   => $booking->id,
            'description'  => $validated['description'],
            'quantity'     => $validated['quantity'],
            'cost'         => $validated['cost'],
            'notes'        => $validated['notes'] ?? null,
            'status'       => LaundryRequest::STATUS_REQUESTED,
            'requested_by' => Auth::id(),
        ]);

        Notification::notifyRole(
            'house_keeping',
            'Permintaan laundry baru',
            'laundry',
            "Kamar {$booking->room->room_number} (booking {$booking->booking_code}) meminta laundry: {$laundry->description}.",
            route('hk.laundry.index')
        );

        return redirect()->route('staff.bookings.show', $booking->id)
            ->with('success', 'Permintaan laundry dikirim ke Housekeeping dan biayanya masuk ke tagihan tamu.');
    }

    /**
     * LANGKAH 1 — FO memulai check-out.
     * Denda telat check-out dihitung otomatis, kamar dikirim ke Housekeeping
     * untuk diperiksa & dibersihkan. Pembayaran BELUM final di tahap ini.
     */
    public function initiateCheckout(Booking $booking)
    {
        if (in_array($booking->status, [Booking::STATUS_AWAITING_CHECKOUT, Booking::STATUS_CHECKED_OUT], true)) {
            return redirect()->back()->with('error', 'Proses check-out untuk booking ini sudah berjalan atau selesai.');
        }

        try {
            DB::transaction(function () use ($booking) {
                $now = now();

                $booking->update([
                    'status'                => Booking::STATUS_AWAITING_CHECKOUT,
                    'checkout_initiated_at' => $now,
                ]);

                // Hitung denda keterlambatan check-out secara otomatis.
                $this->applyLateCheckoutCharge($booking, $now);

                $room = $booking->room;
                $room->update(['status' => Room::STATUS_NEED_CLEANING]);

                CleaningTask::create([
                    'room_id'    => $room->id,
                    'booking_id' => $booking->id,
                    'status'     => CleaningTask::STATUS_PENDING,
                ]);

                Notification::notifyRole(
                    'house_keeping',
                    'Kamar perlu diperiksa & dibersihkan',
                    'cleaning',
                    "Kamar {$room->room_number} (booking {$booking->booking_code}) perlu diperiksa & dibersihkan. Catat jika ada bekas merokok atau kerusakan.",
                    route('hk.cleaning.index')
                );
            });
        } catch (\Throwable $e) {
            \Log::error('Gagal memulai check-out: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat memulai check-out.');
        }

        return redirect()->route('staff.bookings.show', $booking->id)
            ->with('success', "Check-out dimulai. Kamar {$booking->room->room_number} sedang diperiksa Housekeeping. Finalisasi pembayaran setelah inspeksi selesai.");
    }

    /**
     * LANGKAH 3 — FO finalisasi pembayaran (setelah inspeksi HK selesai).
     * Tagihan akhir = harga kamar + seluruh denda. Booking ditandai lunas & checked_out.
     */
    public function finalize(Request $request, Booking $booking)
    {
        if ($booking->status === Booking::STATUS_CHECKED_OUT) {
            return redirect()->back()->with('error', 'Booking ini sudah selesai (checked-out).');
        }

        if ($booking->status !== Booking::STATUS_AWAITING_CHECKOUT) {
            return redirect()->back()->with('error', 'Mulai proses check-out terlebih dahulu sebelum finalisasi.');
        }

        // Pastikan kamar sudah diperiksa Housekeeping agar denda merokok/kerusakan tidak terlewat.
        $inspectionPending = $booking->cleaningTasks()
            ->where('inspection_done', false)
            ->exists();

        if ($inspectionPending) {
            return redirect()->back()->with('error', 'Inspeksi Housekeeping belum selesai. Tunggu laporan inspeksi sebelum finalisasi.');
        }

        try {
            DB::transaction(function () use ($booking) {
                $booking->loadMissing('charges');

                $booking->update([
                    'status'         => Booking::STATUS_CHECKED_OUT,
                    'payment_status' => Booking::PAYMENT_PAID,
                    'check_out_at'   => now(),
                    'total_charges'  => $booking->total_charges_amount,
                ]);
            });
        } catch (\Throwable $e) {
            \Log::error('Gagal finalisasi check-out: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat finalisasi pembayaran.');
        }

        $total = number_format($booking->grand_total, 0, ',', '.');

        return redirect()->route('staff.bookings.index')
            ->with('success', "Check-out selesai. Total dibayar tamu: Rp {$total} (termasuk denda).");
    }

    /**
     * FO menambah denda manual ke sebuah booking (mis. denda lain-lain).
     */
    public function storeCharge(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'type'   => 'required|in:late_checkout,smoking,damage,other',
            'label'  => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'notes'  => 'nullable|string|max:500',
        ]);

        if ($booking->status === Booking::STATUS_CHECKED_OUT) {
            return redirect()->back()->with('error', 'Tidak bisa menambah denda pada booking yang sudah selesai.');
        }

        BookingCharge::create([
            'booking_id'  => $booking->id,
            'type'        => $validated['type'],
            'label'       => $validated['label'],
            'amount'      => $validated['amount'],
            'notes'       => $validated['notes'] ?? null,
            'recorded_by' => Auth::id(),
            'source'      => 'front_office',
        ]);

        return redirect()->route('staff.bookings.show', $booking->id)
            ->with('success', 'Denda berhasil ditambahkan ke tagihan tamu.');
    }

    /**
     * FO mengubah nominal sebuah denda (penyesuaian per transaksi).
     */
    public function updateCharge(Request $request, Booking $booking, BookingCharge $charge)
    {
        abort_unless($charge->booking_id === $booking->id, 404);

        $validated = $request->validate([
            'amount' => 'required|numeric|min:0',
            'notes'  => 'nullable|string|max:500',
        ]);

        if ($booking->status === Booking::STATUS_CHECKED_OUT) {
            return redirect()->back()->with('error', 'Tidak bisa mengubah denda pada booking yang sudah selesai.');
        }

        $charge->update([
            'amount' => $validated['amount'],
            'notes'  => $validated['notes'] ?? $charge->notes,
        ]);

        return redirect()->route('staff.bookings.show', $booking->id)
            ->with('success', 'Nominal denda diperbarui.');
    }

    /**
     * FO menghapus/membatalkan sebuah denda (mis. kebijakan keringanan).
     */
    public function destroyCharge(Booking $booking, BookingCharge $charge)
    {
        abort_unless($charge->booking_id === $booking->id, 404);

        if ($booking->status === Booking::STATUS_CHECKED_OUT) {
            return redirect()->back()->with('error', 'Tidak bisa menghapus denda pada booking yang sudah selesai.');
        }

        $charge->delete();

        return redirect()->route('staff.bookings.show', $booking->id)
            ->with('success', 'Denda dibatalkan.');
    }

    /**
     * Hitung & catat denda keterlambatan check-out berdasarkan tarif di ChargeSetting.
     * Tarif: nominal per jam keterlambatan, dengan batas jam check-out standar & masa toleransi.
     */
    protected function applyLateCheckoutCharge(Booking $booking, Carbon $now): void
    {
        $checkoutHour = (int) ChargeSetting::value(ChargeSetting::KEY_CHECKOUT_HOUR, 12);
        $graceMinutes = (int) ChargeSetting::value(ChargeSetting::KEY_GRACE_MINUTES, 30);
        $ratePerHour  = ChargeSetting::value(ChargeSetting::KEY_LATE_CHECKOUT, 0);

        if ($ratePerHour <= 0) {
            return;
        }

        // Batas check-out = jam standar pada tanggal check-out terjadwal + toleransi.
        $deadline = $booking->check_out_date->copy()
            ->setTime($checkoutHour, 0, 0)
            ->addMinutes($graceMinutes);

        if ($now->lessThanOrEqualTo($deadline)) {
            return; // belum telat
        }

        $hoursLate = (int) ceil($deadline->diffInMinutes($now) / 60);
        $amount    = $ratePerHour * $hoursLate;

        BookingCharge::create([
            'booking_id'  => $booking->id,
            'type'        => BookingCharge::TYPE_LATE_CHECKOUT,
            'label'       => "Denda telat check-out ({$hoursLate} jam)",
            'amount'      => $amount,
            'notes'       => 'Dihitung otomatis: batas check-out ' . $deadline->format('d M Y H:i'),
            'recorded_by' => Auth::id(),
            'source'      => 'front_office',
        ]);
    }
}
