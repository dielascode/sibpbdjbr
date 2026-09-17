<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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

        if ($request->password !== $user->password) {
            return back()->with('error', 'Password salah.');
        }
        if ($user->role === 'admin_logistik') {
            Auth::login($user);
            return redirect()->route('logistik.index');
            // return "halo";
        } else {
            Auth::login($user);
            return redirect()->back();
        }
    }
}
