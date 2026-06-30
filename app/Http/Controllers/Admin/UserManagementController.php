<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller; // Import Controller dasar
use App\Models\User;                 // Import model User
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;   // Untuk mendapatkan user yang sedang login
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule; // Import Rule untuk validasi 'in'

class UserManagementController extends Controller
{
    /**
     * Menampilkan daftar pengguna dengan peran 'user'.
     */
    public function listUsers()
    {
        $users = User::where('role', 'user')
            ->orderBy('name', 'asc')
            ->paginate(15);
        return view('admin.users.index', ['users' => $users, 'roleTitle' => 'Pengguna Biasa']);
    }

    /**
     * Menampilkan daftar pengguna staf (Front Office, Housekeeping, F&B).
     */
    public function listStaff()
    {
        $users = User::whereIn('role', User::STAFF_ROLES)
            ->orderBy('name', 'asc')
            ->paginate(15);
        return view('admin.users.index', ['users' => $users, 'roleTitle' => 'Staff']);
    }

    /**
     * Form tambah akun staf baru.
     */
    public function createStaff()
    {
        $roles = User::STAFF_ROLES;
        $roleLabels = User::roleLabels();
        return view('admin.users.create-staff', compact('roles', 'roleLabels'));
    }

    /**
     * Simpan akun staf baru.
     */
    public function storeStaff(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users,email',
            'role'     => ['required', Rule::in(User::STAFF_ROLES)],
            'password' => 'required|string|min:8|confirmed',
        ], [
            'name.required'      => 'Nama wajib diisi.',
            'email.required'     => 'Email wajib diisi.',
            'email.email'        => 'Format email tidak valid.',
            'email.unique'       => 'Email ini sudah terdaftar.',
            'role.required'      => 'Peran staf wajib dipilih.',
            'role.in'            => 'Pilihan peran tidak valid.',
            'password.required'  => 'Kata sandi wajib diisi.',
            'password.min'       => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        try {
            $user = User::create([
                'name'              => $validated['name'],
                'email'             => $validated['email'],
                'role'              => $validated['role'],
                'password'          => Hash::make($validated['password']),
                'email_verified_at' => now(),
            ]);

            return redirect()->route('admin.staff.index')
                ->with('success', 'Akun staf "' . $user->name . '" (' . $user->role_label . ') berhasil dibuat.');
        } catch (\Exception $e) {
            \Log::error('Gagal membuat staf: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat membuat akun staf. Silakan coba lagi.')
                ->withInput();
        }
    }

    /**
     * Menghapus pengguna (user atau staff) dari database.
     */
    public function destroy(User $user) // $user akan otomatis di-inject berdasarkan ID dari URL
    {
        // Pencegahan agar admin tidak bisa menghapus dirinya sendiri
        if (Auth::id() === $user->id) {
            return redirect()->back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        // Pencegahan agar superadmin tidak bisa menghapus superadmin lain
        if ($user->role === 'superadmin') {
            return redirect()->back()->with('error', 'Tidak dapat menghapus akun Super Admin melalui antarmuka ini.');
        }

        try {
            $userName = $user->name;
            $userRole = $user->role;
            $user->delete();

            // Redirect ke daftar yang sesuai dengan peran user yang dihapus
            $redirectRoute = in_array($userRole, User::STAFF_ROLES, true) ? 'admin.staff.index' : 'admin.users.index';

            return redirect()->route($redirectRoute)
                ->with('success', 'Akun "' . $userName . '" berhasil dihapus.');
        } catch (\Exception $e) {
            // \Log::error('Error deleting user: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat menghapus akun. Pengguna mungkin masih memiliki data terkait (misalnya reservasi).');
        }
    }
    /**
     * Menampilkan form untuk mengedit peran pengguna.
     */
    public function editRole(User $user)
    {
        // Superadmin tidak bisa mengubah peran dirinya sendiri atau superadmin lain
        if ($user->id === Auth::id() || $user->role === 'superadmin') {
            $redirectRoute = in_array($user->role, User::STAFF_ROLES, true) ? 'admin.staff.index' : 'admin.users.index';
            if ($user->id === Auth::id()) {
                return redirect()->route($redirectRoute)->with('error', 'Anda tidak dapat mengubah peran akun Anda sendiri.');
            }
            return redirect()->route($redirectRoute)->with('error', 'Peran Super Admin tidak dapat diubah melalui antarmuka ini.');
        }

        // Peran yang bisa dipilih: customer + seluruh peran staf.
        $roles = array_merge(['user'], User::STAFF_ROLES);
        $roleLabels = User::roleLabels();
        return view('admin.users.edit-role', compact('user', 'roles', 'roleLabels'));
    }

    /**
     * Memperbarui peran pengguna di database.
     */
    public function updateRole(Request $request, User $user)
    {
        // Superadmin tidak bisa mengubah peran dirinya sendiri atau superadmin lain
        if ($user->id === Auth::id() || $user->role === 'superadmin') {
            $redirectRoute = in_array($user->role, User::STAFF_ROLES, true) ? 'admin.staff.index' : 'admin.users.index';
            if ($user->id === Auth::id()) {
                return redirect()->route($redirectRoute)->with('error', 'Anda tidak dapat mengubah peran akun Anda sendiri.');
            }
            return redirect()->route($redirectRoute)->with('error', 'Peran Super Admin tidak dapat diubah melalui antarmuka ini.');
        }

        $availableRoles = array_merge(['user'], User::STAFF_ROLES);
        $validated = $request->validate([
            'role' => [
                'required',
                Rule::in($availableRoles),
            ],
        ], [
            'role.required' => 'Peran baru wajib dipilih.',
            'role.in' => 'Pilihan peran tidak valid.',
        ]);

        try {
            $user->role = $validated['role'];
            $user->save();

            // Redirect ke daftar yang sesuai dengan peran baru.
            $redirectToList = in_array($validated['role'], User::STAFF_ROLES, true) ? 'admin.staff.index' : 'admin.users.index';

            return redirect()->route($redirectToList)
                ->with('success', 'Peran untuk "' . $user->name . '" berhasil diperbarui menjadi "' . $user->role_label . '".');
        } catch (\Exception $e) {
            // \Log::error('Error updating user role: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat memperbarui peran pengguna.')
                ->withInput();
        }
    }
}
