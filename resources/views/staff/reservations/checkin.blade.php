<x-staff-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Check-in Reservasi #') }}{{ $reservation->id }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            @if (session('error'))
            <div class="mb-4 px-4 py-3 rounded bg-red-100 text-red-800 border border-red-200">{{ session('error') }}</div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 md:p-8 text-gray-900 dark:text-gray-100">

                    <a href="{{ route('staff.reservations.index') }}" class="inline-flex items-center text-sm text-blue-600 dark:text-blue-400 hover:underline mb-6">
                        <svg class="w-4 h-4 me-2 rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 10">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5H1m0 0l4 4M1 5l4-4" />
                        </svg>
                        Kembali ke Daftar Reservasi
                    </a>

                    {{-- Ringkasan reservasi --}}
                    <h3 class="text-lg font-semibold mb-4 border-b pb-2 dark:border-gray-700">Ringkasan Reservasi</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-2 text-sm mb-6">
                        <p><span class="font-medium text-gray-600 dark:text-gray-400">Atas Nama:</span> {{ $reservation->booking_name }}</p>
                        <p><span class="font-medium text-gray-600 dark:text-gray-400">Akun:</span> {{ $reservation->user?->name ?? 'N/A' }} ({{ $reservation->user?->email ?? '-' }})</p>
                        <p><span class="font-medium text-gray-600 dark:text-gray-400">Tipe Kamar:</span> {{ $reservation->room?->type ?? 'N/A' }}</p>
                        <p><span class="font-medium text-gray-600 dark:text-gray-400">Harga / malam:</span> Rp {{ number_format($reservation->room?->price ?? 0, 0, ',', '.') }}</p>
                        <p><span class="font-medium text-gray-600 dark:text-gray-400">Check-in:</span> {{ \Carbon\Carbon::parse($reservation->check_in_date)->format('d M Y') }}</p>
                        <p><span class="font-medium text-gray-600 dark:text-gray-400">Check-out:</span> {{ \Carbon\Carbon::parse($reservation->check_out_date)->format('d M Y') }}</p>
                        <p><span class="font-medium text-gray-600 dark:text-gray-400">Total Malam:</span> {{ $reservation->total_nights }} malam</p>
                        <p><span class="font-medium text-gray-600 dark:text-gray-400">Total Harga:</span> Rp {{ number_format($reservation->total_price, 0, ',', '.') }}</p>
                    </div>

                    {{-- Form penugasan kamar fisik --}}
                    <form method="POST" action="{{ route('staff.reservations.checkIn', $reservation->id) }}">
                        @csrf

                        <h3 class="text-lg font-semibold mb-4 border-b pb-2 dark:border-gray-700">Tugaskan Kamar Fisik</h3>

                        @if($availableRooms->isEmpty())
                        <div class="mb-4 px-4 py-3 rounded bg-amber-100 text-amber-800 border border-amber-200">
                            Tidak ada kamar fisik bertipe "{{ $reservation->room?->type }}" yang tersedia saat ini.
                            Bebaskan kamar lain dulu atau periksa status kamar.
                        </div>
                        @endif

                        <div class="mb-4">
                            <label for="room_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Kamar Tersedia ({{ $reservation->room?->type }})</label>
                            <select name="room_id" id="room_id" required class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-200 shadow-sm sm:text-sm">
                                <option value="">-- Pilih Kamar --</option>
                                @foreach($availableRooms as $room)
                                <option value="{{ $room->id }}" @selected(old('room_id') == $room->id)>
                                    Kamar {{ $room->room_number }} (Lantai {{ $room->floor }})
                                </option>
                                @endforeach
                            </select>
                            @error('room_id') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>

                        <div class="mb-6">
                            <label class="inline-flex items-center">
                                <input type="hidden" name="include_breakfast" value="0">
                                <input type="checkbox" name="include_breakfast" value="1" @checked(old('include_breakfast', $reservation->room?->has_breakfast)) class="rounded text-indigo-600">
                                <span class="ml-2 text-sm">Termasuk Breakfast</span>
                            </label>
                        </div>

                        <div class="flex items-center justify-end space-x-4">
                            <a href="{{ route('staff.reservations.index') }}" class="px-4 py-2 bg-gray-200 dark:bg-gray-700 rounded-md text-sm font-semibold text-gray-700 dark:text-gray-200 hover:bg-gray-300">Batal</a>
                            <button type="submit" @disabled($availableRooms->isEmpty()) class="px-4 py-2 bg-green-600 text-white rounded-md text-sm font-semibold hover:bg-green-700 disabled:opacity-50 disabled:cursor-not-allowed">
                                Proses Check-in
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-staff-layout>
