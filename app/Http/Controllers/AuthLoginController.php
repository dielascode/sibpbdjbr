<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthLoginController extends Controller
{
    public function login(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    // Auth::attempt otomatis mengecek email dan hash password
    if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
        $user = Auth::user();

        if ($user->role === 'admin_gudang') {
            return redirect()->route('dashboard');
        } elseif ($user->role === 'admin_pusdalop') {
            return redirect()->route(''); // Isi dengan nama route yang benar
        } elseif ($user->role === 'admin_prabencana') {
            return redirect()->route('');
        } elseif ($user->role === 'super_admin') {
            return redirect()->route('');
        }
    }

    // Jika kombinasi email dan password salah
    return back()->with('error', 'Email tidak ditemukan atau password salah.');
}

}