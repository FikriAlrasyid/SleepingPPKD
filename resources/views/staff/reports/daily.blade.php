<x-staff-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Laporan Harian Front Office') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-full mx-auto sm:px-6 lg:px-8">
            <form method="GET" action="{{ route('staff.reports.daily') }}" class="flex items-end gap-3 mb-6">
                <div>
                    <label for="date" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Tanggal</label>
                    <input type="date" name="date" id="date" value="{{ $date->toDateString() }}"
                        class="mt-1 rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-200 shadow-sm sm:text-sm">
                </div>
                <button type="submit" class="px-4 py-2 bg-gray-700 text-white text-sm rounded-md hover:bg-gray-800">Tampilkan</button>
            </form>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-8">
                <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-sm">
                    <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 tracking-wider">Check-in</h3>
                    <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">{{ $checkIns->count() }}</p>
                </div>
                <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-sm">
                    <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 tracking-wider">Check-out</h3>
                    <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">{{ $checkOuts->count() }}</p>
                </div>
                <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-sm">
                    <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 tracking-wider">Pendapatan Check-in</h3>
                    <p class="mt-2 text-2xl font-bold text-green-600 dark:text-green-400">Rp {{ number_format($revenueToday, 0, ',', '.') }}</p>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg mb-8">
                <div class="p-6 overflow-x-auto">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Check-in Hari Ini</h3>
                    <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                            <tr>
                                <th class="px-6 py-3">Kode</th>
                                <th class="px-6 py-3">Tamu</th>
                                <th class="px-6 py-3">Kamar</th>
                                <th class="px-6 py-3">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($checkIns as $b)
                            <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">{{ $b->booking_code }}</td>
                                <td class="px-6 py-4">{{ $b->customer->name ?? '-' }}</td>
                                <td class="px-6 py-4">{{ $b->room->room_number ?? '-' }}</td>
                                <td class="px-6 py-4">Rp {{ number_format($b->total_price, 0, ',', '.') }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="px-6 py-4 text-center">Tidak ada check-in pada tanggal ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg">
                <div class="p-6 overflow-x-auto">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Check-out Hari Ini</h3>
                    <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                            <tr>
                                <th class="px-6 py-3">Kode</th>
                                <th class="px-6 py-3">Tamu</th>
                                <th class="px-6 py-3">Kamar</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($checkOuts as $b)
                            <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">{{ $b->booking_code }}</td>
                                <td class="px-6 py-4">{{ $b->customer->name ?? '-' }}</td>
                                <td class="px-6 py-4">{{ $b->room->room_number ?? '-' }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="3" class="px-6 py-4 text-center">Tidak ada check-out pada tanggal ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-staff-layout>
