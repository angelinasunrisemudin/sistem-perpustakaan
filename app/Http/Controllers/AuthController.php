<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login()
    {
        return view('auth.login', [
            'title' => 'Masuk',
        ]);
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            $response = redirect()->intended(route('dashboard.index'))->with('success', 'Berhasil masuk.');

            if ($remember) {
                $response->withCookie(cookie('remember_email', $credentials['email'], 60 * 24 * 30));
                $response->withCookie(cookie('remember_password', $credentials['password'], 60 * 24 * 30));
            } else {
                $response->withCookie(cookie()->forget('remember_email'));
                $response->withCookie(cookie()->forget('remember_password'));
            }

            return $response;
        }

        return back()
            ->withErrors(['email' => 'Email atau kata sandi salah.'])
            ->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Berhasil keluar.');
    }

    public function switchUser(Request $request)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
        ]);

        $user = User::findOrFail($validated['user_id']);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route('dashboard.index')
            ->with('success', 'Berhasil berpindah ke akun ' . $user->name . ' (' . $user->role . ').');
    }
}
