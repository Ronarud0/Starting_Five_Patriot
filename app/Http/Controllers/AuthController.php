<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    /**
     * Tampilkan halaman login.
     */
    public function showLogin()
    {
        // Kalau sudah login, langsung redirect ke dashboard
        if (session('id_user')) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    /**
     * Proses login: verifikasi username & password_hash.
     */
    public function login(Request $request)
    {
        $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        // Cari user berdasarkan username
        $user = User::where('username', $request->username)->first();

        // Verifikasi user ada & password cocok dengan password_hash
        if (! $user || ! Hash::check($request->password, $user->password_hash)) {
            return back()
                ->withInput($request->only('username'))
                ->withErrors(['username' => 'Username atau password salah.']);
        }

        // Simpan data user ke session
        $request->session()->regenerate();
        session([
            'id_user'  => $user->id_user,
            'username' => $user->username,
            'nama'     => $user->nama,
            'role'     => $user->role,
        ]);

        return redirect()->route('dashboard');
    }

    /**
     * Logout: hapus session lalu redirect ke login.
     */
    public function logout(Request $request)
    {
        $request->session()->flush();
        $request->session()->regenerate();
        return redirect()->route('login')->with('success', 'Anda telah berhasil logout.');
    }
}
