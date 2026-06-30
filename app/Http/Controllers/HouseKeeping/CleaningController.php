<?php

namespace App\Http\Controllers\HouseKeeping;

use App\Http\Controllers\Controller;
use App\Models\BookingCharge;
use App\Models\ChargeSetting;
use App\Models\CleaningTask;
use App\Models\Notification;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CleaningController extends Controller
{
    /**
     * Daftar tugas pembersihan & inspeksi.
     */
    public function index()
    {
        $pendingTasks = CleaningTask::with(['room', 'booking.customer'])
            ->whereIn('status', [
                CleaningTask::STATUS_PENDING,
                CleaningTask::STATUS_INSPECTED,
                CleaningTask::STATUS_IN_PROGRESS,
            ])
            ->latest()
            ->get();

        $completedTasks = CleaningTask::with(['room', 'assignee'])
            ->where('status', CleaningTask::STATUS_COMPLETED)
            ->latest('completed_at')
            ->take(20)
            ->get();

        return view('hk.cleaning.index', compact('pendingTasks', 'completedTasks'));
    }

    /**
     * LANGKAH 2 — HK memeriksa kamar lalu menyelesaikan pembersihan dalam satu langkah.
     *
     * Jika ditemukan bekas merokok / kerusakan, sistem otomatis membuat denda
     * (BookingCharge) yang masuk ke tagihan TAMU. Setelah itu kamar kembali
     * tersedia dan FO diberi tahu untuk finalisasi pembayaran.
     */
    public function complete(Request $request, CleaningTask $task)
    {
        if ($task->status === CleaningTask::STATUS_COMPLETED) {
            return redirect()->back()->with('error', 'Tugas ini sudah selesai.');
        }

        $validated = $request->validate([
            'smoking_detected' => 'nullable|boolean',
            'damage_found'     => 'nullable|boolean',
            'damage_amount'    => 'nullable|numeric|min:0',
            'inspection_notes' => 'nullable|string|max:1000',
        ]);

        $smoking     = (bool) ($validated['smoking_detected'] ?? false);
        $damageFound = (bool) ($validated['damage_found'] ?? false);
        $damageAmount = $damageFound ? (float) ($validated['damage_amount'] ?? 0) : 0;

        try {
            DB::transaction(function () use ($task, $smoking, $damageFound, $damageAmount, $validated) {
                $now = now();

                $task->update([
                    'status'           => CleaningTask::STATUS_COMPLETED,
                    'inspection_done'  => true,
                    'smoking_detected' => $smoking,
                    'damage_found'     => $damageFound,
                    'damage_amount'    => $damageAmount,
                    'inspection_notes' => $validated['inspection_notes'] ?? null,
                    'inspected_at'     => $now,
                    'inspected_by'     => Auth::id(),
                    'assigned_to'      => Auth::id(),
                    'started_at'       => $task->started_at ?? $now,
                    'completed_at'     => $now,
                ]);

                $booking = $task->booking;

                // Denda merokok: nominal flat dari pengaturan tarif.
                if ($smoking && $booking) {
                    $smokingFine = ChargeSetting::value(ChargeSetting::KEY_SMOKING_FINE, 0);
                    if ($smokingFine > 0) {
                        BookingCharge::create([
                            'booking_id'  => $booking->id,
                            'type'        => BookingCharge::TYPE_SMOKING,
                            'label'       => 'Denda merokok di kamar',
                            'amount'      => $smokingFine,
                            'notes'       => $validated['inspection_notes'] ?? null,
                            'recorded_by' => Auth::id(),
                            'source'      => 'house_keeping',
                        ]);
                    }
                }

                // Denda kerusakan: nominal sesuai temuan HK.
                if ($damageFound && $damageAmount > 0 && $booking) {
                    BookingCharge::create([
                        'booking_id'  => $booking->id,
                        'type'        => BookingCharge::TYPE_DAMAGE,
                        'label'       => 'Denda kerusakan kamar',
                        'amount'      => $damageAmount,
                        'notes'       => $validated['inspection_notes'] ?? null,
                        'recorded_by' => Auth::id(),
                        'source'      => 'house_keeping',
                    ]);
                }

                $room = $task->room;
                $room->update(['status' => Room::STATUS_AVAILABLE]);

                // Beri tahu FO: sertakan ringkasan temuan agar FO tahu ada denda baru.
                $findings = [];
                if ($smoking)     { $findings[] = 'bekas merokok'; }
                if ($damageFound) { $findings[] = 'kerusakan'; }
                $findingText = empty($findings)
                    ? 'Tidak ada temuan denda.'
                    : 'Ditemukan: ' . implode(' & ', $findings) . '. Denda sudah masuk tagihan.';

                Notification::notifyRole(
                    'front_office',
                    'Inspeksi kamar selesai',
                    'cleaning',
                    "Kamar {$room->room_number}" . ($booking ? " (booking {$booking->booking_code})" : '') . " selesai dibersihkan. {$findingText} Silakan finalisasi pembayaran.",
                    $booking ? route('staff.bookings.show', $booking->id) : route('staff.room-status.index')
                );
            });
        } catch (\Throwable $e) {
            \Log::error('Gagal menyelesaikan inspeksi/cleaning: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat memperbarui tugas.');
        }

        return redirect()->route('hk.cleaning.index')
            ->with('success', 'Inspeksi & pembersihan selesai. Kamar kembali tersedia dan FO sudah diberi tahu.');
    }
}
