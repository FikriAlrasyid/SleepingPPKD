<x-hk-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Inspeksi & Pembersihan Kamar') }}
        </h2>
    </x-slot>

    <div class="py-2">
        @if (session('success'))
        <div class="mb-4 px-4 py-3 rounded bg-green-100 text-green-800 border border-green-200">{{ session('success') }}</div>
        @endif
        @if (session('error'))
        <div class="mb-4 px-4 py-3 rounded bg-red-100 text-red-800 border border-red-200">{{ session('error') }}</div>
        @endif

        {{-- TUGAS AKTIF --}}
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg mb-8">
            <div class="p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-1">Perlu Diperiksa & Dibersihkan</h3>
                <p class="text-sm text-gray-500 mb-4">Periksa kamar sebelum dibersihkan. Catat bila ada bekas merokok atau kerusakan — denda otomatis masuk ke tagihan tamu.</p>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                            <tr>
                                <th class="px-6 py-3">Kamar</th>
                                <th class="px-6 py-3">Tipe</th>
                                <th class="px-6 py-3">Tamu</th>
                                <th class="px-6 py-3">Dari Booking</th>
                                <th class="px-6 py-3">Dibuat</th>
                                <th class="px-6 py-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pendingTasks as $task)
                            <tr x-data="{ open: false }" class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">{{ $task->room->room_number ?? '-' }}</td>
                                <td class="px-6 py-4">{{ $task->room->type ?? '-' }}</td>
                                <td class="px-6 py-4">{{ $task->booking->customer->name ?? '-' }}</td>
                                <td class="px-6 py-4">{{ $task->booking->booking_code ?? '-' }}</td>
                                <td class="px-6 py-4">{{ $task->created_at->format('d M Y, H:i') }}</td>
                                <td class="px-6 py-4">
                                    <button type="button" @click="open = true"
                                        class="px-3 py-1.5 bg-indigo-600 text-white text-xs font-semibold rounded-md hover:bg-indigo-700">
                                        Periksa & Selesaikan
                                    </button>

                                    {{-- MODAL INSPEKSI --}}
                                    <div x-show="open" x-cloak
                                        class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
                                        @keydown.escape.window="open = false">
                                        <div @click.away="open = false"
                                            class="bg-white dark:bg-gray-800 rounded-lg shadow-xl w-full max-w-lg p-6 text-left">
                                            <h4 class="text-lg font-semibold text-gray-900 dark:text-white mb-1">
                                                Inspeksi Kamar {{ $task->room->room_number ?? '-' }}
                                            </h4>
                                            <p class="text-sm text-gray-500 mb-4">Booking {{ $task->booking->booking_code ?? '-' }} &bull; {{ $task->booking->customer->name ?? '-' }}</p>

                                            <form action="{{ route('hk.cleaning.complete', $task->id) }}" method="POST"
                                                x-data="{ damage: false }">
                                                @csrf
                                                @method('PUT')

                                                <label class="flex items-start gap-3 p-3 rounded-md border border-gray-200 dark:border-gray-700 mb-3 cursor-pointer">
                                                    <input type="checkbox" name="smoking_detected" value="1"
                                                        class="mt-1 rounded border-gray-300 text-red-600 focus:ring-red-500">
                                                    <span>
                                                        <span class="font-medium text-gray-900 dark:text-gray-100">Ada bekas / bau merokok</span>
                                                        <span class="block text-xs text-gray-500">Denda merokok otomatis ditambahkan ke tagihan tamu.</span>
                                                    </span>
                                                </label>

                                                <label class="flex items-start gap-3 p-3 rounded-md border border-gray-200 dark:border-gray-700 mb-3 cursor-pointer">
                                                    <input type="checkbox" name="damage_found" value="1" x-model="damage"
                                                        class="mt-1 rounded border-gray-300 text-red-600 focus:ring-red-500">
                                                    <span>
                                                        <span class="font-medium text-gray-900 dark:text-gray-100">Ada kerusakan / barang hilang</span>
                                                        <span class="block text-xs text-gray-500">Isi perkiraan biaya kerusakan di bawah.</span>
                                                    </span>
                                                </label>

                                                <div x-show="damage" x-cloak class="mb-3">
                                                    <label class="block text-xs text-gray-500 mb-1">Nominal kerusakan (Rp)</label>
                                                    <input type="number" name="damage_amount" min="0" step="0.01" value="0"
                                                        class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 text-sm">
                                                </div>

                                                <div class="mb-4">
                                                    <label class="block text-xs text-gray-500 mb-1">Catatan inspeksi (opsional)</label>
                                                    <textarea name="inspection_notes" rows="2"
                                                        class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 text-sm"
                                                        placeholder="mis. Asbak penuh puntung, sprei berlubang"></textarea>
                                                </div>

                                                <div class="flex justify-end gap-2">
                                                    <button type="button" @click="open = false"
                                                        class="px-4 py-2 bg-gray-200 dark:bg-gray-700 rounded-md text-sm font-semibold text-gray-700 dark:text-gray-200 hover:bg-gray-300">Batal</button>
                                                    <button type="submit"
                                                        class="px-4 py-2 bg-green-600 text-white rounded-md text-sm font-semibold hover:bg-green-700">
                                                        Selesaikan & Kembalikan Kamar
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-6 py-4 text-center">Tidak ada kamar yang perlu diperiksa. 🎉</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- RIWAYAT --}}
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg">
            <div class="p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Riwayat Selesai (Terbaru)</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                            <tr>
                                <th class="px-6 py-3">Kamar</th>
                                <th class="px-6 py-3">Temuan</th>
                                <th class="px-6 py-3">Diperiksa Oleh</th>
                                <th class="px-6 py-3">Selesai Pada</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($completedTasks as $task)
                            <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">{{ $task->room->room_number ?? '-' }}</td>
                                <td class="px-6 py-4">
                                    @if($task->smoking_detected)<span class="inline-block px-2 py-0.5 mr-1 text-xs rounded bg-red-100 text-red-700">Merokok</span>@endif
                                    @if($task->damage_found)<span class="inline-block px-2 py-0.5 text-xs rounded bg-orange-100 text-orange-700">Kerusakan</span>@endif
                                    @if(!$task->smoking_detected && !$task->damage_found)<span class="text-xs text-gray-400">Bersih</span>@endif
                                </td>
                                <td class="px-6 py-4">{{ $task->assignee->name ?? '-' }}</td>
                                <td class="px-6 py-4">{{ $task->completed_at?->format('d M Y, H:i') ?? '-' }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-6 py-4 text-center">Belum ada riwayat.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <style>[x-cloak]{display:none !important;}</style>
    @endpush
</x-hk-layout>
