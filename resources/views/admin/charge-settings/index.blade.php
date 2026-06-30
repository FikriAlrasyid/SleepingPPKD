<x-admin-layout>
    <x-slot name="header">
        Tarif Denda & Kebijakan Check-out
    </x-slot>

    <div class="space-y-8">
        @if (session('success'))
        <div class="px-4 py-3 rounded bg-green-100 text-green-800 border border-green-200">{{ session('success') }}</div>
        @endif

        <p class="text-gray-600 dark:text-gray-400 text-sm">
            Nilai di sini dipakai sistem untuk menghitung denda saat tamu check-out.
            Ubah sesuai kebijakan hotel. Perubahan langsung berlaku untuk transaksi berikutnya.
        </p>

        {{-- DENDA --}}
        <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Nominal Denda</h3>
            </div>
            <div class="divide-y divide-gray-100 dark:divide-gray-700">
                @forelse($fines as $setting)
                <form action="{{ route('admin.charge-settings.update', $setting->id) }}" method="POST"
                    class="p-6 grid grid-cols-1 md:grid-cols-12 gap-4 items-center">
                    @csrf
                    @method('PUT')
                    <div class="md:col-span-6">
                        <p class="font-medium text-gray-900 dark:text-gray-100">{{ $setting->label }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ $setting->description }}</p>
                    </div>
                    <div class="md:col-span-3">
                        <label class="block text-xs text-gray-500 mb-1">Nominal (Rp{{ $setting->unit === 'fixed_per_hour' ? ' / jam' : '' }})</label>
                        <input type="number" step="0.01" min="0" name="amount" value="{{ $setting->amount }}"
                            class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div class="md:col-span-2">
                        <label class="inline-flex items-center mt-5 text-sm text-gray-700 dark:text-gray-300">
                            <input type="checkbox" name="is_active" value="1" {{ $setting->is_active ? 'checked' : '' }}
                                class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 mr-2">
                            Aktif
                        </label>
                    </div>
                    <div class="md:col-span-1 text-right">
                        <button type="submit" class="px-3 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-md hover:bg-indigo-700">Simpan</button>
                    </div>
                </form>
                @empty
                <p class="p-6 text-gray-500">Belum ada tarif denda.</p>
                @endforelse
            </div>
        </div>

        {{-- KEBIJAKAN --}}
        <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Kebijakan Check-out</h3>
            </div>
            <div class="divide-y divide-gray-100 dark:divide-gray-700">
                @forelse($policies as $setting)
                <form action="{{ route('admin.charge-settings.update', $setting->id) }}" method="POST"
                    class="p-6 grid grid-cols-1 md:grid-cols-12 gap-4 items-center">
                    @csrf
                    @method('PUT')
                    <div class="md:col-span-8">
                        <p class="font-medium text-gray-900 dark:text-gray-100">{{ $setting->label }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ $setting->description }}</p>
                    </div>
                    <div class="md:col-span-3">
                        <input type="number" step="1" min="0" name="amount" value="{{ (int) $setting->amount }}"
                            class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <input type="hidden" name="is_active" value="1">
                    </div>
                    <div class="md:col-span-1 text-right">
                        <button type="submit" class="px-3 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-md hover:bg-indigo-700">Simpan</button>
                    </div>
                </form>
                @empty
                <p class="p-6 text-gray-500">Belum ada kebijakan.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-admin-layout>
