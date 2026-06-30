<x-hk-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Layanan Laundry') }}
        </h2>
    </x-slot>

    <div class="py-2">
        @if (session('success'))
        <div class="mb-4 px-4 py-3 rounded bg-green-100 text-green-800 border border-green-200">{{ session('success') }}</div>
        @endif
        @if (session('error'))
        <div class="mb-4 px-4 py-3 rounded bg-red-100 text-red-800 border border-red-200">{{ session('error') }}</div>
        @endif

        {{-- ANTREAN AKTIF --}}
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg mb-6">
            <div class="p-6 overflow-x-auto">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Permintaan Laundry Aktif</h3>
                <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                        <tr>
                            <th class="px-6 py-3">Kamar</th>
                            <th class="px-6 py-3">Tamu</th>
                            <th class="px-6 py-3">Rincian</th>
                            <th class="px-6 py-3">Jumlah</th>
                            <th class="px-6 py-3">Biaya</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($activeRequests as $req)
                        <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                            <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">{{ $req->booking->room->room_number ?? '-' }}</td>
                            <td class="px-6 py-4">{{ $req->booking->customer->name ?? '-' }}</td>
                            <td class="px-6 py-4">
                                {{ $req->description }}
                                @if($req->notes)<span class="block text-xs text-gray-400">{{ $req->notes }}</span>@endif
                            </td>
                            <td class="px-6 py-4">{{ $req->quantity }}</td>
                            <td class="px-6 py-4">Rp {{ number_format($req->cost, 0, ',', '.') }}</td>
                            <td class="px-6 py-4">
                                @if($req->status === 'processing')
                                <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">Diproses</span>
                                @else
                                <span class="px-2 py-1 text-xs rounded-full bg-amber-100 text-amber-800">Permintaan Baru</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    @if($req->status === 'requested')
                                    <form action="{{ route('hk.laundry.updateStatus', $req->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="status" value="processing">
                                        <button type="submit" class="px-3 py-1.5 bg-blue-600 text-white text-xs font-semibold rounded-md hover:bg-blue-700">Mulai Proses</button>
                                    </form>
                                    @endif
                                    <form action="{{ route('hk.laundry.updateStatus', $req->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="status" value="done">
                                        <button type="submit" class="px-3 py-1.5 bg-green-600 text-white text-xs font-semibold rounded-md hover:bg-green-700">Tandai Selesai</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-6 py-4 text-center">Tidak ada permintaan laundry aktif.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- RIWAYAT SELESAI --}}
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg">
            <div class="p-6 overflow-x-auto">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Riwayat Laundry Selesai</h3>
                <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                        <tr>
                            <th class="px-6 py-3">Kamar</th>
                            <th class="px-6 py-3">Rincian</th>
                            <th class="px-6 py-3">Biaya</th>
                            <th class="px-6 py-3">Diproses Oleh</th>
                            <th class="px-6 py-3">Selesai</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($doneRequests as $req)
                        <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                            <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">{{ $req->booking->room->room_number ?? '-' }}</td>
                            <td class="px-6 py-4">{{ $req->description }}</td>
                            <td class="px-6 py-4">Rp {{ number_format($req->cost, 0, ',', '.') }}</td>
                            <td class="px-6 py-4">{{ $req->processedBy->name ?? '-' }}</td>
                            <td class="px-6 py-4">{{ $req->completed_at?->format('d M Y H:i') ?? '-' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-center">Belum ada riwayat laundry.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-hk-layout>
