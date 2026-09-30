<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthLoginController extends Controller
{
    public function showLogin()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if (!Auth::attempt($credentials)) {
            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Email atau password salah.');
        }

        $request->session()->regenerate();

        $user = Auth::user();

        switch ($user->role) {

            case 'superadmin':
                return redirect()->route('superadmin.dashboard');

            case 'admin_pusdalop':
                return redirect()->route('pusdalop.dashboard');

            case 'admin_logistik':
                return redirect()->route('logistik.dashboard');

            case 'admin_praben':
                return redirect()->route('prabencana.dashboard');

            default:
                Auth::logout();

                return redirect()
                    ->route('login')
                    ->with('error', 'Role pengguna tidak dikenali.');
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'Berhasil logout.');
    }
}
