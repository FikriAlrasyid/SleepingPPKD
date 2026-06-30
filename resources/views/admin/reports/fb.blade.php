<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Laporan Food & Beverage') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-full mx-auto sm:px-6 lg:px-8">
            <form method="GET" action="{{ route('admin.reports.fb') }}" class="flex flex-wrap items-end gap-3 mb-6">
                <div>
                    <label for="from" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Dari</label>
                    <input type="date" name="from" id="from" value="{{ $from->toDateString() }}"
                        class="mt-1 rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-200 shadow-sm sm:text-sm">
                </div>
                <div>
                    <label for="to" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Sampai</label>
                    <input type="date" name="to" id="to" value="{{ $to->toDateString() }}"
                        class="mt-1 rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-200 shadow-sm sm:text-sm">
                </div>
                <button type="submit" class="px-4 py-2 bg-gray-700 text-white text-sm rounded-md hover:bg-gray-800">Tampilkan</button>
            </form>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-8">
                <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-sm">
                    <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 tracking-wider">Total Pesanan</h3>
                    <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">{{ $totalBreakfasts }}</p>
                </div>
                <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-sm">
                    <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 tracking-wider">Disiapkan</h3>
                    <p class="mt-2 text-3xl font-bold text-green-600 dark:text-green-400">{{ $preparedCount }}</p>
                </div>
                <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-sm">
                    <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 tracking-wider">Menunggu</h3>
                    <p class="mt-2 text-3xl font-bold text-amber-600 dark:text-amber-400">{{ $pendingCount }}</p>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg">
                <div class="p-6 overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                            <tr>
                                <th class="px-6 py-3">Tanggal</th>
                                <th class="px-6 py-3">Kamar</th>
                                <th class="px-6 py-3">Tamu</th>
                                <th class="px-6 py-3">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($breakfasts as $bf)
                            <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                <td class="px-6 py-4">{{ $bf->breakfast_date->format('d M Y') }}</td>
                                <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">{{ $bf->booking->room->room_number ?? '-' }}</td>
                                <td class="px-6 py-4">{{ $bf->booking->customer->name ?? '-' }}</td>
                                <td class="px-6 py-4">{{ ucfirst($bf->status) }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="px-6 py-4 text-center">Tidak ada data pada rentang ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
