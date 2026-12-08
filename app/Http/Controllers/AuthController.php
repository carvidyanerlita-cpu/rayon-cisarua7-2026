<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('dashboard'))
                ->with('success', 'Selamat datang kembali, ' . Auth::user()->name . '!');
        }

        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('dashboard')->with('success', 'Anda telah berhasil keluar dari sistem.');
    }

    public function quickLogin($role)
    {
        if (!in_array($role, ['admin', 'siswa'])) {
            return redirect()->route('login');
        }

        // Cari user berdasarkan role, jika belum ada otomatis dibuatkan
        $user = User::firstOrCreate(
            ['role' => $role],
            [
                'name' => $role === 'admin' ? 'Admin Rayon Cisarua 7' : 'Siswa Cisarua 7',
                'email' => $role . '@sicisarua7.test',
                'password' => bcrypt('password'),
            ]
        );

        Auth::login($user);
        request()->session()->regenerate();

        return redirect()->route('dashboard')
            ->with('success', 'Berhasil masuk sebagai ' . strtoupper($role) . ' (' . $user->name . ')');
    }
}