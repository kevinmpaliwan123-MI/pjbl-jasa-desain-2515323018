<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Menampilkan form registrasi.
     * Dipanggil oleh route GET /register (nama route: register).
     */
    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * Mendaftarkan akun pelanggan baru, lalu langsung login.
     * Dipanggil oleh route POST /register.
     *
     * Password tidak di-hash di sini: model User punya cast 'password' => 'hashed',
     * jadi Laravel meng-hash otomatis saat disimpan. role tidak ikut dikirim;
     * kolomnya bernilai bawaan 'pelanggan'.
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'name.required' => 'Nama wajib diisi.',
            'name.max' => 'Nama maksimal 100 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal 255 karakter.',
            'email.unique' => 'Email ini sudah terdaftar. Silakan login.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ]);

        $user = User::create($validated);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('akun')
            ->with('success', 'Registrasi berhasil. Selamat datang, ' . $user->name . '.');
    }

    /**
     * Menampilkan form login.
     * Dipanggil oleh route GET /login (nama route: login). Nama route 'login'
     * dipakai Laravel untuk mengarahkan tamu yang membuka halaman ber-middleware auth.
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Memeriksa email dan password, lalu membuat sesi login.
     * Dipanggil oleh route POST /login.
     *
     * Auth::attempt() mencari pengguna berdasarkan email dan mencocokkan password
     * dengan hash di database. session()->regenerate() mengganti id sesi setelah
     * login berhasil (mencegah session fixation). redirect()->intended() kembali ke
     * halaman yang tadinya diminta sebelum dipaksa login; bila tidak ada, admin ke
     * dashboard admin dan pelanggan ke halaman akun.
     */
    public function login(Request $request)
    {
        $kredensial = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if (Auth::attempt($kredensial, $request->boolean('ingat'))) {
            $request->session()->regenerate();

            $tujuan = Auth::user()->isAdmin() ? route('admin.dashboard') : route('akun');

            return redirect()->intended($tujuan)
                ->with('success', 'Login berhasil.');
        }

        // Pesan sengaja tidak menyebut mana yang salah (email atau password),
        // supaya orang lain tidak bisa menebak email mana yang terdaftar.
        return back()
            ->withErrors(['email' => 'Email atau password salah.'])
            ->onlyInput('email');
    }

    /**
     * Mengakhiri sesi login.
     * Dipanggil oleh route POST /logout. Memakai POST (bukan tautan GET) supaya
     * logout terlindungi token CSRF.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('beranda')
            ->with('success', 'Anda sudah logout.');
    }
}
