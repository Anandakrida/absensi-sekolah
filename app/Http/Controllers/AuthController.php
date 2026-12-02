<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    // MENAMPILKAN HALAMAN LOGIN
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectByRole();
        }

        return view('auth.login');
    }

    // PROSES LOGIN
    public function login(Request $request)
    {
        // Validasi input
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Cari akun berdasarkan email
        $user = User::where('email', $request->email)->first();

        // Jika akun tidak ditemukan
        if (!$user) {
            return back()->withErrors([
                'email' => 'Email atau password salah!'
            ])->onlyInput('email');
        }

        // Cek status akun
        if (!$user->is_active) {
            return back()->withErrors([
                'email' => 'Akun Anda tidak aktif!'
            ])->onlyInput('email');
        }

        // Cek password menggunakan Bcrypt
        if (!Hash::check($request->password, $user->password)) {
            return back()->withErrors([
                'email' => 'Email atau password salah!'
            ])->onlyInput('email');
        }

        // Login berhasil
        Auth::login($user);

        // Regenerasi session untuk keamanan
        $request->session()->regenerate();

        // Arahkan sesuai role
        return $this->redirectByRole();
    }

    // REDIRECT BERDASARKAN ROLE
    private function redirectByRole()
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($user->role === 'guru') {
            return redirect()->route('guru.dashboard');
        }

        if ($user->role === 'siswa') {
            return redirect()->route('siswa.dashboard');
        }

        Auth::logout();

        return redirect()->route('login')
            ->withErrors([
                'email' => 'Role pengguna tidak valid!'
            ]);
    }

    // LOGOUT
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Berhasil logout!');
    }

    // DASHBOARD ADMIN
    public function adminDashboard()
    {
        abort_unless(Auth::user()->role === 'admin', 403);

        return view('dashboard.admin');
    }

    // DASHBOARD GURU
    public function guruDashboard()
    {
        abort_unless(Auth::user()->role === 'guru', 403);

        return view('dashboard.guru');
    }

    // DASHBOARD SISWA
    public function siswaDashboard()
    {
        abort_unless(Auth::user()->role === 'siswa', 403);

        return view('dashboard.siswa');
    }
}
