<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        $customers = Customer::query()
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('identity_number', 'like', "%{$search}%");
            })
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('staff.customers.index', compact('customers', 'search'));
    }

    public function create()
    {
        return view('staff.customers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'            => 'required|string|max:255',
            'identity_number' => 'nullable|string|max:100',
            'phone'           => 'nullable|string|max:50',
            'email'           => 'nullable|email|max:255',
            'address'         => 'nullable|string',
        ], [
            'name.required' => 'Nama customer wajib diisi.',
            'email.email'   => 'Format email tidak valid.',
        ]);

        Customer::create($validated);

        return redirect()->route('staff.customers.index')
            ->with('success', 'Customer "' . $validated['name'] . '" berhasil ditambahkan.');
    }

    public function edit(Customer $customer)
    {
        return view('staff.customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'name'            => 'required|string|max:255',
            'identity_number' => 'nullable|string|max:100',
            'phone'           => 'nullable|string|max:50',
            'email'           => 'nullable|email|max:255',
            'address'         => 'nullable|string',
        ], [
            'name.required' => 'Nama customer wajib diisi.',
            'email.email'   => 'Format email tidak valid.',
        ]);

        $customer->update($validated);

        return redirect()->route('staff.customers.index')
            ->with('success', 'Data customer "' . $customer->name . '" berhasil diperbarui.');
    }

    public function destroy(Customer $customer)
    {
        try {
            $name = $customer->name;
            $customer->delete();

            return redirect()->route('staff.customers.index')
                ->with('success', 'Customer "' . $name . '" berhasil dihapus.');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->route('staff.customers.index')
                ->with('error', 'Customer tidak dapat dihapus karena masih memiliki data booking terkait.');
        }
    }
}
