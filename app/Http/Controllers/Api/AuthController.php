<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email'       => ['required', 'email'],
            'password'    => ['required', 'string'],
            'device_name' => ['nullable', 'string', 'max:100'],
        ]);

        $user = User::where('email', $data['email'])->first();

            if (
            ! $user ||
            ! Hash::check($data['password'], $user->password) ||
            ! $user->is_active
        ) {
            throw ValidationException::withMessages([
                'email' => ['Email atau password salah, atau akun tidak aktif.'],
            ]);
        }

        return response()->json([
            'token' => $user->createToken($data['device_name'] ?? 'mobile')->plainTextToken,
            'user'  => $this->userData($user),
        ]);
    }


    public function loginTrc(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'device_name' => ['nullable', 'string', 'max:100'],
        ]);

        $user = User::where('email', $data['email'])->first();

        // Hanya akun TRC yang aktif yang boleh login
        if (
            ! $user ||
            $user->role !== 'trc' ||
            ! $user->is_active ||
            ! Hash::check($data['password'], $user->password)
        ) {
            throw ValidationException::withMessages([
                'email' => [
                    'Email atau password salah, atau akun bukan petugas TRC yang aktif.'
                ],
            ]);
        }

        $token = $user->createToken(
            $data['device_name'] ?? 'trc-mobile'
        )->plainTextToken;

        return response()->json([
            'token' => $token,
            'user' => $this->userData($user),
        ]);
    }


    public function me(Request $request): JsonResponse
    {
        return response()->json(['user' => $this->userData($request->user())]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Berhasil logout.']);
    }

    private function userData(User $user): array
    {
        return $user->only(['id', 'name', 'email', 'role', 'position', 'phone_number']);
    }
}