@if ($errors->any())
<div class="mb-4 px-4 py-3 rounded bg-red-100 text-red-800 border border-red-200">
    <ul class="list-disc list-inside text-sm">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="space-y-4">
    <div>
        <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nama <span class="text-red-500">*</span></label>
        <input type="text" name="name" id="name" value="{{ old('name', $customer->name ?? '') }}" required
            class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-200 shadow-sm sm:text-sm">
    </div>
    <div>
        <label for="identity_number" class="block text-sm font-medium text-gray-700 dark:text-gray-300">No. Identitas (KTP/Paspor)</label>
        <input type="text" name="identity_number" id="identity_number" value="{{ old('identity_number', $customer->identity_number ?? '') }}"
            class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-200 shadow-sm sm:text-sm">
    </div>
    <div>
        <label for="phone" class="block text-sm font-medium text-gray-700 dark:text-gray-300">No. Telepon</label>
        <input type="text" name="phone" id="phone" value="{{ old('phone', $customer->phone ?? '') }}"
            class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-200 shadow-sm sm:text-sm">
    </div>
    <div>
        <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Email</label>
        <input type="email" name="email" id="email" value="{{ old('email', $customer->email ?? '') }}"
            class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-200 shadow-sm sm:text-sm">
    </div>
    <div>
        <label for="address" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Alamat</label>
        <textarea name="address" id="address" rows="2"
            class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-200 shadow-sm sm:text-sm">{{ old('address', $customer->address ?? '') }}</textarea>
    </div>
</div>
