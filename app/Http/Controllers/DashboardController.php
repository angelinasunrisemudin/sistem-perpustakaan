<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Throwable;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard.index', [
            'title' => 'Dashboard',
            'totalUsers' => User::count(),
            'superadminCount' => User::where('role', 'Superadmin')->count(),
            'adminCount' => User::where('role', 'Admin')->count(),
        ]);
    }

    public function show()
    {
        return view('dashboard.show', [
            'title' => 'My Profile',
            'user' => auth()->user(),
        ]);
    }

    public function edit()
    {
        return view('dashboard.edit', [
            'title' => 'Change User',
            'user' => auth()->user(),
        ]);
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $isSensitiveChange = $request->filled('password')
            || strtolower((string) $request->input('email')) !== strtolower((string) $user->email);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'current_password' => [
                Rule::requiredIf($isSensitiveChange),
                'nullable',
                'string',
                'current_password',
            ],
            'password' => ['nullable', 'string', Password::min(8)->letters()->numbers(), 'confirmed'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:1024'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.string' => 'Nama lengkap harus berupa teks.',
            'name.max' => 'Nama lengkap maksimal 255 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal 255 karakter.',
            'email.unique' => 'Email sudah terdaftar.',
            'current_password.required' => 'Kata sandi saat ini wajib diisi untuk mengubah email atau kata sandi.',
            'current_password.current_password' => 'Kata sandi saat ini tidak sesuai.',
            'password.string' => 'Kata sandi baru harus berupa teks.',
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
            'password.letters' => 'Kata sandi baru harus mengandung huruf.',
            'password.numbers' => 'Kata sandi baru harus mengandung angka.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'avatar.image' => 'Avatar harus berupa file gambar.',
            'avatar.mimes' => 'Format avatar harus JPG, JPEG, PNG, atau WEBP.',
            'avatar.max' => 'Ukuran avatar maksimal 1MB.',
        ]);

        try {
            unset($validated['current_password']);

            $newPassword = $validated['password'] ?? null;

            if (empty($newPassword)) {
                unset($validated['password']);
            }

            $oldAvatar = $user->avatar;

            if ($request->hasFile('avatar')) {
                $validated['avatar'] = $request->file('avatar')->store('avatars', 'public');
            }

            $user->update($validated);

            if (! empty($newPassword)) {
                Auth::logoutOtherDevices($newPassword);
                $request->session()->regenerate();
            }

            if ($request->hasFile('avatar') && $oldAvatar) {
                Storage::disk('public')->delete($oldAvatar);
            }

            return redirect()->route('dashboard.show')->with('success', 'Profil berhasil diperbarui.');
        } catch (Throwable $e) {
            report($e);

            if (is_string($validated['avatar'] ?? null)) {
                Storage::disk('public')->delete($validated['avatar']);
            }

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat memperbarui profil. Silakan coba lagi.');
        }
    }
}
