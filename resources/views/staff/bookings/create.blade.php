<x-staff-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Check-in Tamu (Walk-in)') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            @if (session('error'))
            <div class="mb-4 px-4 py-3 rounded bg-red-100 text-red-800 border border-red-200">{{ session('error') }}</div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 md:p-8 text-gray-900 dark:text-gray-100">
                    <form method="POST" action="{{ route('staff.bookings.store') }}" x-data="{ existing: true }">
                        @csrf

                        {{-- PILIH / BUAT CUSTOMER --}}
                        <h3 class="text-lg font-semibold mb-4 border-b pb-2 dark:border-gray-700">Data Tamu</h3>

                        <div class="mb-4">
                            <label class="inline-flex items-center mr-6">
                                <input type="radio" name="customer_mode" value="existing" x-model="existing" :checked="existing" @click="existing = true" class="text-indigo-600">
                                <span class="ml-2 text-sm">Customer Terdaftar</span>
                            </label>
                            <label class="inline-flex items-center">
                                <input type="radio" name="customer_mode" value="new" @click="existing = false" class="text-indigo-600">
                                <span class="ml-2 text-sm">Tamu Baru</span>
                            </label>
                        </div>

                        <div class="mb-4" x-show="existing">
                            <label for="customer_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Pilih Customer</label>
                            <select name="customer_id" id="customer_id" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-200 shadow-sm sm:text-sm">
                                <option value="">-- Pilih Customer --</option>
                                @foreach($customers as $customer)
                                <option value="{{ $customer->id }}" @selected(old('customer_id') == $customer->id)>{{ $customer->name }} @if($customer->phone)({{ $customer->phone }})@endif</option>
                                @endforeach
                            </select>
                            @error('customer_id') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>

                        <div x-show="!existing" class="space-y-4 mb-4">
                            <div>
                                <label for="customer_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nama Tamu</label>
                                <input type="text" name="customer_name" id="customer_name" value="{{ old('customer_name') }}" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-200 shadow-sm sm:text-sm">
                                @error('customer_name') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="identity_number" class="block text-sm font-medium text-gray-700 dark:text-gray-300">No. Identitas (KTP/Paspor)</label>
                                <input type="text" name="identity_number" id="identity_number" value="{{ old('identity_number') }}" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-200 shadow-sm sm:text-sm">
                            </div>
                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700 dark:text-gray-300">No. Telepon</label>
                                <input type="text" name="phone" id="phone" value="{{ old('phone') }}" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-200 shadow-sm sm:text-sm">
                            </div>
                        </div>

                        {{-- DETAIL BOOKING --}}
                        <h3 class="text-lg font-semibold mb-4 mt-6 border-b pb-2 dark:border-gray-700">Detail Booking</h3>

                        <div class="mb-4">
                            <label for="room_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Kamar Tersedia</label>
                            <select name="room_id" id="room_id" required class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-200 shadow-sm sm:text-sm">
                                <option value="">-- Pilih Kamar --</option>
                                @forelse($availableRooms as $room)
                                <option value="{{ $room->id }}" @selected(old('room_id') == $room->id)>
                                    Kamar {{ $room->room_number }} - {{ $room->type }} (Rp {{ number_format($room->price, 0, ',', '.') }}/malam)
                                </option>
                                @empty
                                <option value="" disabled>Tidak ada kamar tersedia</option>
                                @endforelse
                            </select>
                            @error('room_id') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label for="check_in_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Tanggal Check-in</label>
                                <input type="date" name="check_in_date" id="check_in_date" value="{{ old('check_in_date', date('Y-m-d')) }}" required class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-200 shadow-sm sm:text-sm">
                                @error('check_in_date') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="check_out_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Tanggal Check-out</label>
                                <input type="date" name="check_out_date" id="check_out_date" value="{{ old('check_out_date') }}" required class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-200 shadow-sm sm:text-sm">
                                @error('check_out_date') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="inline-flex items-center">
                                <input type="hidden" name="include_breakfast" value="0">
                                <input type="checkbox" name="include_breakfast" value="1" @checked(old('include_breakfast')) class="rounded text-indigo-600">
                                <span class="ml-2 text-sm">Termasuk Breakfast</span>
                            </label>
                        </div>

                        <div class="mb-6">
                            <label for="notes" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Catatan (opsional)</label>
                            <textarea name="notes" id="notes" rows="2" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-200 shadow-sm sm:text-sm">{{ old('notes') }}</textarea>
                        </div>

                        <div class="flex items-center justify-end space-x-4">
                            <a href="{{ route('staff.bookings.index') }}" class="px-4 py-2 bg-gray-200 dark:bg-gray-700 rounded-md text-sm font-semibold text-gray-700 dark:text-gray-200 hover:bg-gray-300">Batal</a>
                            <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-md text-sm font-semibold hover:bg-green-700">Proses Check-in</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-staff-layout>

<script>
    // Get today's local date components
        const today = new Date();
        const yyyy = today.getFullYear();
        let mm = today.getMonth() + 1; // Months start at 0
        let dd = today.getDate();

        // Format month and day to always have two digits (YYYY-MM-DD)
        if (mm < 10) mm = '0' + mm;
        if (dd < 10) dd = '0' + dd;

        const formattedToday = `${yyyy}-${mm}-${dd}`;

        // Set the min attribute to today's date
        document.getElementById('check_in_date').setAttribute('min', formattedToday);
        document.getElementById('check_out_date').setAttribute('min', formattedToday);
</script>

