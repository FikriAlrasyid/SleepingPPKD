<x-hk-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard House Keeping') }}
        </h2>
    </x-slot>

    <div class="py-2">
        @if (session('success'))
        <div class="mb-4 px-4 py-3 rounded bg-green-100 text-green-800 border border-green-200">{{ session('success') }}</div>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-8">
            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-sm">
                <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 tracking-wider">Tugas Belum Selesai</h3>
                <p class="mt-2 text-3xl font-bold text-amber-600 dark:text-amber-400">{{ $pendingCount }}</p>
            </div>
            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-sm">
                <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 tracking-wider">Kamar Perlu Dibersihkan</h3>
                <p class="mt-2 text-3xl font-bold text-red-600 dark:text-red-400">{{ $needCleaningRooms }}</p>
            </div>
            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-sm">
                <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 tracking-wider">Selesai Hari Ini</h3>
                <p class="mt-2 text-3xl font-bold text-green-600 dark:text-green-400">{{ $completedToday }}</p>
            </div>
        </div>

        <div class="mb-6">
            <a href="{{ route('hk.cleaning.index') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-lg hover:bg-indigo-700 transition">
                <i class="fas fa-broom mr-2"></i> Lihat Semua Tugas
            </a>
        </div>

        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg">
            <div class="p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Tugas Terbaru</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                            <tr>
                                <th class="px-6 py-3">Kamar</th>
                                <th class="px-6 py-3">Status</th>
                                <th class="px-6 py-3">Dibuat</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pendingTasks as $task)
                            <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">{{ $task->room->room_number ?? '-' }} ({{ $task->room->type ?? '-' }})</td>
                                <td class="px-6 py-4">{{ str_replace('_', ' ', ucfirst($task->status)) }}</td>
                                <td class="px-6 py-4">{{ $task->created_at->format('d M Y, H:i') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="px-6 py-4 text-center">Tidak ada tugas pembersihan.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-hk-layout>
