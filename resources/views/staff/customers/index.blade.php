<x-staff-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Manajemen Customer') }}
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

            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
                <form method="GET" action="{{ route('staff.customers.index') }}" class="flex gap-2">
                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama / telepon / identitas"
                        class="rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-200 shadow-sm sm:text-sm w-64">
                    <button type="submit" class="px-4 py-2 bg-gray-700 text-white text-sm rounded-md hover:bg-gray-800">Cari</button>
                </form>
                <a href="{{ route('staff.customers.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-lg hover:bg-indigo-700 transition">
                    <i class="fas fa-plus mr-2"></i> Tambah Customer
                </a>
            </div>

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg">
                <div class="p-6 overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                            <tr>
                                <th class="px-6 py-3">Nama</th>
                                <th class="px-6 py-3">No. Identitas</th>
                                <th class="px-6 py-3">Telepon</th>
                                <th class="px-6 py-3">Email</th>
                                <th class="px-6 py-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($customers as $customer)
                            <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">{{ $customer->name }}</td>
                                <td class="px-6 py-4">{{ $customer->identity_number ?? '-' }}</td>
                                <td class="px-6 py-4">{{ $customer->phone ?? '-' }}</td>
                                <td class="px-6 py-4">{{ $customer->email ?? '-' }}</td>
                                <td class="px-6 py-4 space-x-2 whitespace-nowrap">
                                    <a href="{{ route('staff.customers.edit', $customer->id) }}" class="text-indigo-600 hover:underline">Edit</a>
                                    <form action="{{ route('staff.customers.destroy', $customer->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin hapus customer ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-4 text-center">Belum ada data customer.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="mt-4">
                        {{ $customers->links() }}
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-staff-layout>
