<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChargeSetting;
use Illuminate\Http\Request;

class ChargeSettingController extends Controller
{
    /**
     * Daftar pengaturan tarif denda & kebijakan (dapat diedit Superadmin).
     */
    public function index()
    {
        $fines    = ChargeSetting::where('category', 'fine')->orderBy('label')->get();
        $policies = ChargeSetting::where('category', 'policy')->orderBy('label')->get();

        return view('admin.charge-settings.index', compact('fines', 'policies'));
    }

    /**
     * Simpan perubahan tarif denda / kebijakan.
     */
    public function update(Request $request, ChargeSetting $chargeSetting)
    {
        $validated = $request->validate([
            'amount'    => 'required|numeric|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $chargeSetting->update([
            'amount'    => $validated['amount'],
            // Checkbox yang di-uncheck tidak mengirim field apa pun; boolean() mengembalikan
            // false dalam kasus itu, sehingga denda bisa benar-benar dinonaktifkan.
            // Form kebijakan mengirim hidden is_active=1 sehingga tetap aktif.
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.charge-settings.index')
            ->with('success', "Tarif \"{$chargeSetting->label}\" berhasil diperbarui.");
    }
}
