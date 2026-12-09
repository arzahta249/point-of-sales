<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Halaman awal publik: fokus langsung ke Sales / Kasir.
     */
    public function portal(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    public function loginForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $user = User::where('username', $request->username)->first();

        if (! $user || ! Hash::check($request->password, $user->password_hash)) {
            return back()->withErrors([
                'username' => 'Username atau password salah.',
            ])->withInput($request->only('username'));
        }

        // Normalisasi role 'sales' -> 'kasir'
        $userRole = $user->role === 'sales' ? 'kasir' : $user->role;

        // Login publik (/ & /login) khusus untuk Sales / Kasir
        if ($userRole !== 'kasir') {
            return back()->withErrors([
                'username' => 'Username atau password salah.',
            ])->withInput($request->only('username'));
        }

        // Cek status persetujuan Admin
        $status = $user->status ?? 'aktif';
        if ($status === 'pending') {
            return back()->withErrors([
                'username' => 'Akun Sales Anda masih menunggu persetujuan Admin. Silakan hubungi Admin untuk mengaktifkan akun.',
            ])->withInput($request->only('username'));
        }

        if ($status === 'ditolak') {
            return back()->withErrors([
                'username' => 'Pendaftaran akun Sales Anda ditolak oleh Admin.',
            ])->withInput($request->only('username'));
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    public function registerForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $request->validate([
            'nama'     => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:100', 'unique:users,username', 'alpha_dash'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'nama.required'       => 'Nama lengkap wajib diisi.',
            'username.required'   => 'Username wajib diisi.',
            'username.unique'     => 'Username sudah digunakan, silakan pilih yang lain.',
            'username.alpha_dash' => 'Username hanya boleh huruf, angka, strip, dan underscore.',
            'password.required'   => 'Password wajib diisi.',
            'password.min'        => 'Password minimal 6 karakter.',
            'password.confirmed'  => 'Konfirmasi password tidak cocok.',
        ]);

        $userData = [
            'nama'          => $request->nama,
            'username'      => $request->username,
            'password_hash' => Hash::make($request->password),
            'role'          => 'kasir',
        ];
        if (Schema::hasColumn('users', 'status')) {
            $userData['status'] = 'pending';
        }
        User::create($userData);

        return redirect()->route('login')
            ->with('success', 'Pendaftaran akun Sales berhasil! Akun Anda berstatus MENUNGGU PERSETUJUAN Admin sebelum dapat digunakan untuk login.');
    }

    public function adminLoginForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.admin-login');
    }

    public function adminLogin(Request $request): RedirectResponse
    {
        $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $user = User::where('username', $request->username)->first();

        if (! $user || ! Hash::check($request->password, $user->password_hash)) {
            return back()->withErrors([
                'username' => 'Username atau password salah.',
            ])->withInput($request->only('username'));
        }

        // Route /admin khusus untuk Admin & Pemilik
        if (! in_array($user->role, ['admin', 'pemilik'], true)) {
            return back()->withErrors([
                'username' => 'Akses ditolak! Halaman ini khusus untuk Administrator dan Pemilik.',
            ])->withInput($request->only('username'));
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    public function logout(Request $request): RedirectResponse
    {
        $isInternal = in_array($request->user()?->role, ['admin', 'pemilik'], true);
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route($isInternal ? 'admin.login' : 'login');
    }
}
