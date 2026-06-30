<x-fb-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard Food & Beverage') }}
        </h2>
    </x-slot>

    <div class="py-2">
        @if (session('success'))
        <div class="mb-4 px-4 py-3 rounded bg-green-100 text-green-800 border border-green-200">{{ session('success') }}</div>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-4 gap-6 mb-8">
            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-sm">
                <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 tracking-wider">Pesanan Hari Ini</h3>
                <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">{{ $totalToday }}</p>
            </div>
            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-sm">
                <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 tracking-wider">Belum Disiapkan (Hari Ini)</h3>
                <p class="mt-2 text-3xl font-bold text-amber-600 dark:text-amber-400">{{ $pendingToday }}</p>
            </div>
            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-sm">
                <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 tracking-wider">Sudah Disiapkan (Hari Ini)</h3>
                <p class="mt-2 text-3xl font-bold text-green-600 dark:text-green-400">{{ $preparedToday }}</p>
            </div>
            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-sm">
                <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 tracking-wider">Antrean (Termasuk Mendatang)</h3>
                <p class="mt-2 text-3xl font-bold text-indigo-600 dark:text-indigo-400">{{ $pendingUpcoming }}</p>
            </div>
        </div>

        <div class="mb-6">
            <a href="{{ route('fb.breakfast.index') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-lg hover:bg-indigo-700 transition">
                <i class="fas fa-utensils mr-2"></i> Kelola Breakfast
            </a>
        </div>

        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg">
            <div class="p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Antrean Pesanan Breakfast (Belum Disiapkan)</h3>
                <div class="overflow-x-auto">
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
                            @forelse($upcomingBreakfasts as $bf)
                            <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    {{ \Carbon\Carbon::parse($bf->breakfast_date)->format('d M Y') }}
                                    @if(\Carbon\Carbon::parse($bf->breakfast_date)->isToday())
                                    <span class="ml-1 px-1.5 py-0.5 text-[10px] rounded bg-indigo-100 text-indigo-700">Hari ini</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">{{ $bf->booking->room->room_number ?? '-' }}</td>
                                <td class="px-6 py-4">{{ $bf->booking->customer->name ?? '-' }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 text-xs rounded-full bg-amber-100 text-amber-800">Menunggu</span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-6 py-4 text-center">Tidak ada antrean pesanan breakfast.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-fb-layout>
