<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('pages.profile', [
            'title' => 'User Profile',
            'user' => $request->user(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nip' => [
                'nullable',
                'string',
                'max:25',
                'regex:/^[0-9]+$/',
                Rule::unique('users', 'nip')->ignore($user->id),
            ],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'phone_number' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+]+$/'],
            'position' => ['nullable', 'string', 'max:100'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'nip.regex' => 'NIP pegawai hanya boleh berisi karakter angka.',
            'nip.unique' => 'NIP pegawai tersebut sudah terdaftar pada akun lain.',
            'nip.max' => 'NIP pegawai maksimal 25 digit.',
            'phone_number.regex' => 'Nomor HP hanya boleh berisi angka atau tanda +.',
        ]);

        $validated['nip'] = filled($validated['nip'] ?? null) ? $validated['nip'] : null;

        if ($request->hasFile('avatar')) {
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }

            $validated['avatar'] = $request->file('avatar')->store('avatars', 'public');
        } else {
            unset($validated['avatar']);
        }

        if ($validated['email'] !== $user->email) {
            $user->email_verified_at = null;
        }

        $user->fill($validated);
        $user->save();

        return redirect()
            ->route('profile')
            ->with('success', 'Informasi profil dan NIP pegawai berhasil diperbarui.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('updatePassword', [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $request->user()->update([
            'password' => $validated['password'],
        ]);

        return redirect()
            ->route('profile')
            ->with('success', 'Kata sandi akun berhasil diperbarui.');
    }
}