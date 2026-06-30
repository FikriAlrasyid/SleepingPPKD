<x-staff-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Detail Booking') }} - {{ $booking->booking_code }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
            <div class="mb-4 px-4 py-3 rounded bg-green-100 text-green-800 border border-green-200">{{ session('success') }}</div>
            @endif
            @if (session('error'))
            <div class="mb-4 px-4 py-3 rounded bg-red-100 text-red-800 border border-red-200">{{ session('error') }}</div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 md:p-8 text-gray-900 dark:text-gray-100">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <p class="text-xs text-gray-500 uppercase">Kode Booking</p>
                            <p class="font-semibold">{{ $booking->booking_code }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase">Status</p>
                            <p class="font-semibold">{{ str_replace('_', ' ', ucfirst($booking->status)) }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase">Status Pembayaran</p>
                            <p class="font-semibold">
                                @if($booking->payment_status === 'paid')
                                <span class="text-green-600">Lunas</span>
                                @else
                                <span class="text-amber-600">Belum Lunas</span>
                                @endif
                            </p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase">Nama Tamu</p>
                            <p class="font-semibold">{{ $booking->customer->name ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase">No. Identitas</p>
                            <p class="font-semibold">{{ $booking->customer->identity_number ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase">Kamar</p>
                            <p class="font-semibold">{{ $booking->room->room_number ?? '-' }} - {{ $booking->room->type ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase">Harga Total</p>
                            <p class="font-semibold">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase">Check-in</p>
                            <p class="font-semibold">{{ $booking->check_in_date->format('d M Y') }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase">Check-out</p>
                            <p class="font-semibold">{{ $booking->check_out_date->format('d M Y') }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase">Jumlah Malam</p>
                            <p class="font-semibold">{{ $booking->total_nights }} malam</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase">Breakfast</p>
                            <p class="font-semibold">{{ $booking->include_breakfast ? 'Ya' : 'Tidak' }}</p>
                        </div>
                    </div>

                    @if($booking->notes)
                    <div class="mt-4">
                        <p class="text-xs text-gray-500 uppercase">Catatan</p>
                        <p>{{ $booking->notes }}</p>
                    </div>
                    @endif
                </div>
            </div>

            {{-- RINCIAN TAGIHAN TAMU (kamar + denda) --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 md:p-8 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-semibold mb-4">Rincian Tagihan</h3>

                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span>Harga kamar ({{ $booking->total_nights }} malam)</span>
                            <span class="font-medium">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                        </div>

                        @foreach($booking->charges as $charge)
                        <div class="flex justify-between items-start border-t border-dashed border-gray-200 dark:border-gray-700 pt-2">
                            <div>
                                <span class="text-red-600 dark:text-red-400">{{ $charge->label }}</span>
                                @if($charge->notes)
                                <span class="block text-xs text-gray-400">{{ $charge->notes }}</span>
                                @endif
                                <span class="block text-[11px] text-gray-400">
                                    Dicatat oleh {{ $charge->recordedBy->name ?? '-' }}
                                    ({{ $charge->source === 'house_keeping' ? 'Housekeeping' : 'Front Office' }})
                                </span>
                            </div>
                            <div class="flex items-center gap-3 shrink-0">
                                <span class="font-medium text-red-600 dark:text-red-400">+ Rp {{ number_format($charge->amount, 0, ',', '.') }}</span>
                                @if($booking->status !== 'checked_out')
                                <form action="{{ route('staff.bookings.charges.destroy', [$booking->id, $charge->id]) }}" method="POST"
                                    onsubmit="return confirm('Batalkan denda ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs text-gray-400 hover:text-red-600" title="Batalkan denda">
                                        <i class="fas fa-times-circle"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </div>
                        @endforeach

                        @foreach($booking->laundryRequests as $laundry)
                        <div class="flex justify-between items-start border-t border-dashed border-gray-200 dark:border-gray-700 pt-2">
                            <div>
                                <span class="text-blue-600 dark:text-blue-400">Laundry: {{ $laundry->description }} ({{ $laundry->quantity }} item)</span>
                                <span class="block text-[11px] text-gray-400">
                                    @if($laundry->status === 'done') Selesai
                                    @elseif($laundry->status === 'processing') Sedang diproses
                                    @else Menunggu diproses HK @endif
                                </span>
                            </div>
                            <span class="font-medium text-blue-600 dark:text-blue-400 shrink-0">+ Rp {{ number_format($laundry->cost, 0, ',', '.') }}</span>
                        </div>
                        @endforeach

                        <div class="flex justify-between border-t-2 border-gray-300 dark:border-gray-600 pt-3 mt-2 text-base">
                            <span class="font-semibold">Total yang harus dibayar tamu</span>
                            <span class="font-bold text-indigo-600 dark:text-indigo-400">Rp {{ number_format($booking->grand_total, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    {{-- Tambah denda manual (hanya jika belum checked-out) --}}
                    @if($booking->status !== 'checked_out')
                    <details class="mt-6">
                        <summary class="cursor-pointer text-sm font-semibold text-gray-700 dark:text-gray-300">+ Tambah denda manual</summary>
                        <form action="{{ route('staff.bookings.charges.store', $booking->id) }}" method="POST"
                            class="mt-3 grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                            @csrf
                            <div class="sm:col-span-3">
                                <label class="block text-xs text-gray-500 mb-1">Jenis</label>
                                <select name="type" class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 text-sm">
                                    <option value="other">Lain-lain</option>
                                    <option value="damage">Kerusakan</option>
                                    <option value="smoking">Merokok</option>
                                    <option value="late_checkout">Telat check-out</option>
                                </select>
                            </div>
                            <div class="sm:col-span-5">
                                <label class="block text-xs text-gray-500 mb-1">Keterangan</label>
                                <input type="text" name="label" required placeholder="mis. Handuk hilang"
                                    class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 text-sm">
                            </div>
                            <div class="sm:col-span-3">
                                <label class="block text-xs text-gray-500 mb-1">Nominal (Rp)</label>
                                <input type="number" name="amount" min="0" step="0.01" required value="0"
                                    class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 text-sm">
                            </div>
                            <div class="sm:col-span-1">
                                <button type="submit" class="w-full px-3 py-2 bg-gray-700 text-white text-sm rounded-md hover:bg-gray-800">+</button>
                            </div>
                        </form>
                    </details>
                    @endif
                </div>
            </div>

            {{-- LAYANAN LAUNDRY --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 md:p-8 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-semibold mb-4">Layanan Laundry</h3>

                    @if($booking->laundryRequests->isEmpty())
                    <p class="text-sm text-gray-500 mb-4">Belum ada permintaan laundry untuk tamu ini.</p>
                    @else
                    <div class="space-y-2 text-sm mb-4">
                        @foreach($booking->laundryRequests as $laundry)
                        <div class="flex justify-between items-start border-b border-dashed border-gray-200 dark:border-gray-700 pb-2">
                            <div>
                                <span class="font-medium">{{ $laundry->description }}</span>
                                <span class="text-gray-400">({{ $laundry->quantity }} item)</span>
                                <span class="block text-xs">
                                    @if($laundry->status === 'done')
                                    <span class="text-green-600">Selesai</span>
                                    @elseif($laundry->status === 'processing')
                                    <span class="text-blue-600">Sedang diproses Housekeeping</span>
                                    @else
                                    <span class="text-amber-600">Menunggu diproses Housekeeping</span>
                                    @endif
                                </span>
                            </div>
                            <span class="font-medium shrink-0">Rp {{ number_format($laundry->cost, 0, ',', '.') }}</span>
                        </div>
                        @endforeach
                    </div>
                    @endif

                    @if($booking->status !== 'checked_out')
                    <details>
                        <summary class="cursor-pointer text-sm font-semibold text-gray-700 dark:text-gray-300">+ Minta layanan laundry</summary>
                        <form action="{{ route('staff.bookings.laundry.store', $booking->id) }}" method="POST"
                            class="mt-3 grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                            @csrf
                            <div class="sm:col-span-5">
                                <label class="block text-xs text-gray-500 mb-1">Rincian Cucian</label>
                                <input type="text" name="description" required placeholder="mis. 3 kemeja, 2 celana"
                                    class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 text-sm">
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-xs text-gray-500 mb-1">Jumlah</label>
                                <input type="number" name="quantity" min="1" required value="1"
                                    class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 text-sm">
                            </div>
                            <div class="sm:col-span-4">
                                <label class="block text-xs text-gray-500 mb-1">Biaya (Rp)</label>
                                <input type="number" name="cost" min="0" step="0.01" required value="0"
                                    class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 text-sm">
                            </div>
                            <div class="sm:col-span-1">
                                <button type="submit" class="w-full px-3 py-2 bg-blue-600 text-white text-sm rounded-md hover:bg-blue-700">+</button>
                            </div>
                        </form>
                    </details>
                    @endif
                </div>
            </div>

            {{-- TANDA TANGAN DIGITAL --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 md:p-8 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-semibold mb-2">Tanda Tangan Tamu</h3>

                    @if($booking->signature)
                    {{-- Sudah ada tanda tangan tersimpan: tampilkan, tidak perlu tanda tangan ulang --}}
                    <div id="signed-block">
                        <p class="text-sm text-green-600 mb-3">
                            <i class="fas fa-check-circle"></i>
                            Tanda tangan sudah direkam saat check-in
                            @if($booking->signed_at) ({{ $booking->signed_at->format('d M Y H:i') }}) @endif.
                        </p>
                        <img src="{{ $booking->signature }}" alt="Tanda tangan tamu" class="border rounded-lg max-w-xs bg-white">
                        @if($booking->status !== 'checked_out')
                        <div class="mt-3">
                            <button type="button" id="resign-btn" class="text-xs text-gray-500 hover:text-indigo-600 underline">Tanda tangan ulang</button>
                        </div>
                        @endif
                    </div>
                    @endif

                    {{-- Pad tanda tangan: tampil jika belum ada TTD, atau saat "tanda tangan ulang" --}}
                    <div id="signature-block" class="{{ $booking->signature ? 'hidden' : '' }}">
                        <p class="text-sm text-gray-500 mb-4">Mohon tamu menandatangani di kotak di bawah ini saat check-in.</p>

                        <div class="border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-lg inline-block bg-white">
                            <canvas id="signature-pad" width="600" height="200" class="rounded-lg touch-none max-w-full"></canvas>
                        </div>

                        <div class="mt-4 flex items-center space-x-3">
                            <button type="button" id="clear-signature" class="px-4 py-2 bg-gray-200 dark:bg-gray-700 rounded-md text-sm font-semibold text-gray-700 dark:text-gray-200 hover:bg-gray-300">Hapus</button>
                            <button type="button" id="save-signature" class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm font-semibold hover:bg-indigo-700">Simpan Tanda Tangan</button>
                            <span id="signature-status" class="text-sm text-green-600 hidden">Menyimpan...</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-between">
                <a href="{{ route('staff.bookings.index') }}" class="px-4 py-2 bg-gray-200 dark:bg-gray-700 rounded-md text-sm font-semibold text-gray-700 dark:text-gray-200 hover:bg-gray-300">Kembali</a>

                <div class="flex items-center gap-3">
                    @if($booking->status === 'checked_in')
                    {{-- LANGKAH 1: FO memulai check-out --}}
                    <form action="{{ route('staff.bookings.initiateCheckout', $booking->id) }}" method="POST"
                        onsubmit="return confirm('Mulai proses check-out? Kamar akan dikirim ke Housekeeping untuk diperiksa & dibersihkan.');">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="px-4 py-2 bg-amber-600 text-white rounded-md text-sm font-semibold hover:bg-amber-700">
                            Mulai Check-out
                        </button>
                    </form>
                    @elseif($booking->status === 'awaiting_checkout')
                    {{-- LANGKAH 3: FO finalisasi pembayaran setelah inspeksi HK --}}
                    @php
                        $inspectionPending = $booking->cleaningTasks->where('inspection_done', false)->count() > 0;
                    @endphp
                    <form action="{{ route('staff.bookings.finalize', $booking->id) }}" method="POST"
                        onsubmit="return confirm('Finalisasi pembayaran sebesar Rp {{ number_format($booking->grand_total, 0, ',', '.') }} dan selesaikan check-out?');">
                        @csrf
                        @method('PUT')
                        <button type="submit"
                            class="px-4 py-2 rounded-md text-sm font-semibold text-white {{ $inspectionPending ? 'bg-gray-400 cursor-not-allowed' : 'bg-green-600 hover:bg-green-700' }}"
                            {{ $inspectionPending ? 'disabled' : '' }}>
                            {{ $inspectionPending ? 'Menunggu Inspeksi HK...' : 'Finalisasi & Bayar' }}
                        </button>
                    </form>
                    @else
                    <span class="px-4 py-2 bg-green-100 text-green-800 rounded-md text-sm font-semibold">Check-out Selesai</span>
                    <a href="{{ route('staff.bookings.receipt', $booking->id) }}" target="_blank"
                        class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm font-semibold hover:bg-indigo-700">
                        <i class="fas fa-receipt mr-1"></i> Cetak Struk
                    </a>
                    @endif
                </div>
            </div>

        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const canvas = document.getElementById('signature-pad');
            if (!canvas || typeof SignaturePad === 'undefined') return;

            const signaturePad = new SignaturePad(canvas, { backgroundColor: 'rgb(255,255,255)' });
            const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            const saveUrl = "{{ route('staff.bookings.signature', $booking->id) }}";

            const clearBtn = document.getElementById('clear-signature');
            const saveBtn = document.getElementById('save-signature');
            const statusEl = document.getElementById('signature-status');
            const resignBtn = document.getElementById('resign-btn');

            clearBtn.addEventListener('click', function () {
                signaturePad.clear();
            });

            // Tombol "tanda tangan ulang": tampilkan pad kembali
            if (resignBtn) {
                resignBtn.addEventListener('click', function () {
                    document.getElementById('signed-block').classList.add('hidden');
                    document.getElementById('signature-block').classList.remove('hidden');
                });
            }

            saveBtn.addEventListener('click', function () {
                if (signaturePad.isEmpty()) {
                    alert('Mohon tanda tangani terlebih dahulu.');
                    return;
                }
                statusEl.textContent = 'Menyimpan...';
                statusEl.classList.remove('hidden', 'text-red-600');

                fetch(saveUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrf,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ signature: signaturePad.toDataURL('image/png') }),
                })
                .then(res => res.ok ? res.json() : Promise.reject(res))
                .then(data => {
                    statusEl.textContent = data.message || 'Tanda tangan tersimpan.';
                    statusEl.classList.add('text-green-600');
                    // muat ulang agar tampil blok "sudah ditandatangani"
                    setTimeout(() => window.location.reload(), 600);
                })
                .catch(() => {
                    statusEl.textContent = 'Gagal menyimpan tanda tangan.';
                    statusEl.classList.add('text-red-600');
                });
            });
        });
    </script>
    @endpush
</x-staff-layout>
