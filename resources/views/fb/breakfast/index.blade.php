<x-fb-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Manajemen Breakfast') }}
        </h2>
    </x-slot>

    <div class="py-2">
        @if (session('success'))
        <div class="mb-4 px-4 py-3 rounded bg-green-100 text-green-800 border border-green-200">{{ session('success') }}</div>
        @endif
        @if (session('error'))
        <div class="mb-4 px-4 py-3 rounded bg-red-100 text-red-800 border border-red-200">{{ session('error') }}</div>
        @endif

        <form method="GET" action="{{ route('fb.breakfast.index') }}" class="flex items-end gap-3 mb-6">
            <div>
                <label for="date" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Filter Tanggal</label>
                <input type="date" name="date" id="date" value="{{ $date?->toDateString() }}"
                    class="mt-1 rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-200 shadow-sm sm:text-sm">
            </div>
            <button type="submit" class="px-4 py-2 bg-gray-700 text-white text-sm rounded-md hover:bg-gray-800">Tampilkan</button>
            @if($date)
            <a href="{{ route('fb.breakfast.index') }}" class="px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200 text-sm rounded-md hover:bg-gray-300">Semua Antrean</a>
            @endif
        </form>

        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg">
            <div class="p-6 overflow-x-auto">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">
                    {{ $date ? 'Pesanan untuk ' . $date->format('d M Y') : 'Semua Pesanan Belum Disiapkan (Termasuk Mendatang)' }}
                </h3>
                <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                        <tr>
                            <th class="px-6 py-3">Tanggal</th>
                            <th class="px-6 py-3">Kamar</th>
                            <th class="px-6 py-3">Tamu</th>
                            <th class="px-6 py-3">Kode Booking</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($breakfasts as $bf)
                        <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                            <td class="px-6 py-4 whitespace-nowrap">
                                {{ \Carbon\Carbon::parse($bf->breakfast_date)->format('d M Y') }}
                                @if(\Carbon\Carbon::parse($bf->breakfast_date)->isToday())
                                <span class="ml-1 px-1.5 py-0.5 text-[10px] rounded bg-indigo-100 text-indigo-700">Hari ini</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">{{ $bf->booking->room->room_number ?? '-' }}</td>
                            <td class="px-6 py-4">{{ $bf->booking->customer->name ?? '-' }}</td>
                            <td class="px-6 py-4">{{ $bf->booking->booking_code ?? '-' }}</td>
                            <td class="px-6 py-4">
                                @if($bf->status === 'prepared')
                                <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Disiapkan</span>
                                @else
                                <span class="px-2 py-1 text-xs rounded-full bg-amber-100 text-amber-800">Menunggu</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @if($bf->status !== 'prepared')
                                <form action="{{ route('fb.breakfast.prepare', $bf->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="px-3 py-1.5 bg-green-600 text-white text-xs font-semibold rounded-md hover:bg-green-700">Tandai Siap</button>
                                </form>
                                @else
                                <span class="text-xs text-gray-400">—</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-4 text-center">Tidak ada pesanan breakfast{{ $date ? ' pada tanggal ini' : '' }}.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-fb-layout>
