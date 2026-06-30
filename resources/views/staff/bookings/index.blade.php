<x-staff-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Daftar Booking') }}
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

            <div class="mb-6">
                <a href="{{ route('staff.bookings.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-lg hover:bg-indigo-700 transition">
                    <i class="fas fa-user-plus mr-2"></i> Check-in Tamu Baru
                </a>
            </div>

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg">
                <div class="p-6 overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                            <tr>
                                <th class="px-6 py-3">Kode</th>
                                <th class="px-6 py-3">Tamu</th>
                                <th class="px-6 py-3">Kamar</th>
                                <th class="px-6 py-3">Check-in</th>
                                <th class="px-6 py-3">Check-out</th>
                                <th class="px-6 py-3">Breakfast</th>
                                <th class="px-6 py-3">Status</th>
                                <th class="px-6 py-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                            $statusClasses = [
                                'checked_in'        => 'bg-green-100 text-green-800',
                                'awaiting_checkout' => 'bg-amber-100 text-amber-800',
                                'checked_out'       => 'bg-gray-100 text-gray-700',
                                'cancelled'         => 'bg-red-100 text-red-800',
                            ];
                            @endphp
                            @forelse($bookings as $booking)
                            <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">{{ $booking->booking_code }}</td>
                                <td class="px-6 py-4">{{ $booking->customer->name ?? 'N/A' }}</td>
                                <td class="px-6 py-4">{{ $booking->room->room_number ?? '-' }}</td>
                                <td class="px-6 py-4">{{ $booking->check_in_date->format('d M Y') }}</td>
                                <td class="px-6 py-4">{{ $booking->check_out_date->format('d M Y') }}</td>
                                <td class="px-6 py-4">{{ $booking->include_breakfast ? 'Ya' : 'Tidak' }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $statusClasses[$booking->status] ?? 'bg-gray-100 text-gray-800' }}">
                                        {{ str_replace('_', ' ', ucfirst($booking->status)) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 space-x-2 whitespace-nowrap">
                                    <a href="{{ route('staff.bookings.show', $booking->id) }}" class="text-indigo-600 hover:underline">Detail</a>
                                    @if($booking->status === 'checked_in')
                                    <form action="{{ route('staff.bookings.initiateCheckout', $booking->id) }}" method="POST" class="inline" onsubmit="return confirm('Mulai proses check-out? Kamar akan dikirim ke Housekeeping untuk diperiksa.');">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="text-amber-600 hover:underline">Mulai Check-out</button>
                                    </form>
                                    @elseif($booking->status === 'awaiting_checkout')
                                    <a href="{{ route('staff.bookings.show', $booking->id) }}" class="text-green-600 hover:underline">Finalisasi</a>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="px-6 py-4 text-center">Belum ada data booking.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="mt-4">
                        {{ $bookings->links() }}
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-staff-layout>
