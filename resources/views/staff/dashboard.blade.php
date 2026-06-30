<x-staff-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard Front Office') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-full mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
            <div class="mb-4 px-4 py-3 rounded bg-green-100 text-green-800 border border-green-200">{{ session('success') }}</div>
            @endif
            @if (session('error'))
            <div class="mb-4 px-4 py-3 rounded bg-red-100 text-red-800 border border-red-200">{{ session('error') }}</div>
            @endif

            {{-- ALERT: Reservasi online menunggu konfirmasi --}}
            @if($pendingReservationsCount > 0)
            <a href="{{ route('staff.reservations.index', ['status' => 'Pending']) }}"
                class="flex items-center justify-between mb-6 px-5 py-4 rounded-lg bg-yellow-50 border border-yellow-300 text-yellow-900 hover:bg-yellow-100 transition dark:bg-yellow-500/10 dark:border-yellow-500/40 dark:text-yellow-200">
                <div class="flex items-center">
                    <i class="fas fa-bell text-xl mr-3"></i>
                    <span class="font-medium">
                        Ada {{ $pendingReservationsCount }} reservasi online menunggu konfirmasi Anda.
                    </span>
                </div>
                <span class="text-sm font-semibold underline">Tinjau sekarang &rarr;</span>
            </a>
            @endif

            {{-- KARTU STATISTIK --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-sm">
                    <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 tracking-wider">Check-in Hari Ini</h3>
                    <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">{{ $checkInsTodayCount }}</p>
                </div>
                <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-sm">
                    <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 tracking-wider">Check-out Hari Ini</h3>
                    <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">{{ $checkOutsTodayCount }}</p>
                </div>
                <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-sm">
                    <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 tracking-wider">Kamar Terisi</h3>
                    <p class="mt-2 text-3xl font-bold text-red-600 dark:text-red-400">{{ $occupiedRoomsCount }}</p>
                </div>
                <a href="{{ route('staff.reservations.index', ['status' => 'Pending']) }}" class="block bg-white dark:bg-gray-800 p-6 rounded-lg shadow-sm hover:ring-2 hover:ring-yellow-400 transition">
                    <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 tracking-wider">Menunggu Konfirmasi</h3>
                    <p class="mt-2 text-3xl font-bold text-yellow-600 dark:text-yellow-400">{{ $pendingReservationsCount }}</p>
                </a>
            </div>

            <div class="mb-6">
                <a href="{{ route('staff.bookings.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-lg hover:bg-indigo-700 transition">
                    <i class="fas fa-user-plus mr-2"></i> Check-in Tamu Baru
                </a>
            </div>

            {{-- TABEL TAMU YANG SEDANG MENGINAP --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Tamu Sedang Menginap</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                <tr>
                                    <th class="px-6 py-3">Kode Booking</th>
                                    <th class="px-6 py-3">Tamu</th>
                                    <th class="px-6 py-3">Kamar</th>
                                    <th class="px-6 py-3">Check-out</th>
                                    <th class="px-6 py-3">Breakfast</th>
                                    <th class="px-6 py-3">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($activeBookings as $booking)
                                <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                    <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">{{ $booking->booking_code }}</td>
                                    <td class="px-6 py-4">{{ $booking->customer->name ?? 'N/A' }}</td>
                                    <td class="px-6 py-4">{{ $booking->room->room_number ?? '-' }} ({{ $booking->room->type ?? '-' }})</td>
                                    <td class="px-6 py-4">{{ $booking->check_out_date->format('d M Y') }}</td>
                                    <td class="px-6 py-4">
                                        @if($booking->include_breakfast)
                                        <span class="px-2 py-1 text-xs rounded-full bg-amber-100 text-amber-800">Ya</span>
                                        @else
                                        <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-600">Tidak</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        <a href="{{ route('staff.bookings.show', $booking->id) }}" class="text-indigo-600 hover:underline">Detail</a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-4 text-center">Tidak ada tamu yang sedang menginap.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-staff-layout>
