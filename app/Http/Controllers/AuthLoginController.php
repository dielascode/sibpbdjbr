<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthLoginController extends Controller
{
    public function showLogin(): View
    {
        return view('admin.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        // Hanya akun yang aktif yang boleh login.
        $credentials['is_active'] = true;

        if (! Auth::attempt($credentials)) {
            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Email atau password salah, atau akun Anda sedang dinonaktifkan.');
        }

        $request->session()->regenerate();

        $user = $request->user();

        // Tiap role diarahkan ke dashboard divisinya masing-masing
        $route = match ($user->role) {
            'super_admin'    => 'admin.dashboard',
            'admin_praben'   => 'prabencana.index',
            'kepala_prabencana' => 'prabencana.index',
            'admin_gudang'   => 'logistic.dashboard',
            'admin_logistik' => 'logistic.dashboard',
            'kepala_logistik' => 'logistic.dashboard',
            'admin_pusdalop' => 'incident_reports.index',
            'kepala_pusdalop' => 'incident_reports.index',  // Pusdalop tanpa beranda, langsung ke daftar insiden
            default          => null,
        };

        if ($route === null) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('login')
                ->with('error', 'Role pengguna tidak dikenali.');
        }

        return redirect()->route($route);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'Berhasil logout.');
    }
}