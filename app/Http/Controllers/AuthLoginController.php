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
        $user = User::where('email', $request->email) //gaboleh ngambil db buat datanya
                ->where('password', $request->password)
                ->first();

        if (!$user) {
            return back()->with('error', 'Email tidak ditemukan.');
        }

        if (!Hash::check($request->password, $user->password)) {
            return back()->with('error', 'Password salah.');
        }

        Auth::login($user);

        if ($user->role === 'admin_gudang') {
            return redirect()->route('logistik.index');
            // return "halo";
        } elseif ($user->role === 'admin_pusdalop') {
            return redirect()->route('');
        } elseif ($user->role === 'admin_prabencana') {
            return redirect()->route('');
        } elseif ($user->role === 'superadmin') {
            return redirect()->route('');
            
        }
    }
}
