<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
 * Menampilkan daftar user.
 */
    public function index(Request $request)
    {
        $role = Auth::user()->role;

        $managedRole = match ($role) {
            'kepala_prabencana' => 'admin_praben',
            'kepala_pusdalop' => 'admin_pusdalop',
            'kepala_logistik' => 'admin_logistik',
            default => null,
        };

        // Hanya Super Admin dan Kepala Divisi yang boleh melihat halaman ini.
        abort_unless(
            $role === 'super_admin' || $managedRole !== null,
            403
        );

        $users = User::query()
            ->when($managedRole, function ($query) use ($managedRole) {
                $query->where('role', $managedRole);
            })
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    /**
     * Menentukan role admin yang boleh dikelola Kepala Divisi.
     */
    private function getManagedRole(): ?string
    {
        return match (Auth::user()->role) {
            'kepala_prabencana' => 'admin_praben',
            'kepala_pusdalop' => 'admin_pusdalop',
            'kepala_logistik' => 'admin_logistik',
            default => null,
        };
    }

    /**
     * Menonaktifkan akun admin sesuai divisi.
     */
    public function deactivate(User $user)
    {
        $managedRole = $this->getManagedRole();

        // Hanya Kepala Divisi yang boleh melakukan tindakan ini.
        abort_unless($managedRole !== null, 403);

        // Kepala Divisi hanya boleh menonaktifkan admin divisinya sendiri.
        abort_unless($user->role === $managedRole, 403);

        if (! $user->is_active) {
            return back()->with('info', 'Akun tersebut sudah nonaktif.');
        }

        $user->is_active = false;
        $user->save();

        return redirect()
            ->route('head.users.index')
            ->with('success', 'Akun admin berhasil dinonaktifkan.');
    }

    /**
     * Mengaktifkan kembali akun admin sesuai divisi.
     */
    public function activate(User $user)
    {
        $managedRole = $this->getManagedRole();

        // Hanya Kepala Divisi yang boleh melakukan tindakan ini.
        abort_unless($managedRole !== null, 403);

        // Kepala Divisi hanya boleh mengaktifkan admin divisinya sendiri.
        abort_unless($user->role === $managedRole, 403);

        if ($user->is_active) {
            return back()->with('info', 'Akun tersebut sudah aktif.');
        }

        $user->is_active = true;
        $user->save();

        return redirect()
            ->route('head.users.index')
            ->with('success', 'Akun admin berhasil diaktifkan kembali.');
    }
    /**
     * Menampilkan form tambah user.
     */
    public function create()
    {
        return view('admin.users.create');
    }

    /**
     * Menyimpan user baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
            ],

            'phone_number' => [
                'nullable',
                'string',
                'max:20',
            ],

            'role' => [
                'required',
                'in:admin_pusdalop,admin_praben,admin_gudang,admin_logistik',
            ],

            'position' => [
                'required',
                'string',
                'max:255',
            ],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'phone_number' => $validated['phone_number'] ?? null,
            'role' => $validated['role'],
            'position' => $validated['position'],
        ]);

        return redirect()
            ->route('user.index')
            ->with('success', 'User berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit user.
     */
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Memperbarui data user.
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email,'.$user->id,
            ],

            'password' => [
                'nullable',
                'string',
                'min:8',
            ],

            'phone_number' => [
                'nullable',
                'string',
                'max:20',
            ],

            'role' => [
                'required',
                'in:admin_pusdalop,admin_praben,admin_gudang,admin_logistik',
            ],

            'position' => [
                'required',
                'string',
                'max:255',
            ],
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->phone_number = $validated['phone_number'] ?? null;
        $user->role = $validated['role'];
        $user->position = $validated['position'];

        // Password hanya diubah kalau user mengisinya.
        if (! empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()
            ->route('user.index')
            ->with('success', 'Data user berhasil diperbarui.');
    }

    /**
     * Menghapus user.
     */
    public function destroy(User $user)
    {
        $user->delete();

        return redirect()
            ->route('user.index')
            ->with('success', 'User berhasil dihapus.');
    }
}
