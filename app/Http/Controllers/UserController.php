<?php

namespace App\Http\Controllers;

use App\Models\StockLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $role   = $request->input('role');
        $status = $request->input('status');
        $search = $request->input('search');
        $hasStatus = Schema::hasColumn('users', 'status');

        $users = User::withCount(['transactions', 'stockLogs'])
            ->when($role, fn ($q) => $q->where('role', $role))
            ->when($hasStatus && $status, fn ($q) => $q->where('status', $status))
            ->when($search, function ($q, $search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('nama', 'like', "%{$search}%")
                        ->orWhere('username', 'like', "%{$search}%");
                });
            })
            ->when($hasStatus, fn ($q) => $q->orderByRaw("CASE WHEN status = 'pending' THEN 0 ELSE 1 END"))
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        $pendingUsers = $hasStatus
            ? User::where('status', 'pending')->orderBy('id', 'desc')->get()
            : collect();

        // Monitor aktivitas stok terbaru untuk Pemilik
        $recentActivities = StockLog::with(['user', 'product'])
            ->orderByDesc('tanggal')
            ->limit(8)
            ->get();

        return view('users.index', compact('users', 'pendingUsers', 'recentActivities', 'role', 'status', 'search'));
    }

    public function create(): View
    {
        return view('users.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nama'     => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:100', 'unique:users,username', 'alpha_dash'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'role'     => ['required', 'in:admin,kasir,pemilik'],
        ], [
            'nama.required'       => 'Nama wajib diisi.',
            'username.required'   => 'Username wajib diisi.',
            'username.unique'     => 'Username sudah digunakan.',
            'username.alpha_dash' => 'Username hanya boleh huruf, angka, strip, dan underscore.',
            'password.required'   => 'Password wajib diisi.',
            'password.min'        => 'Password minimal 6 karakter.',
            'password.confirmed'  => 'Konfirmasi password tidak cocok.',
            'role.required'       => 'Role wajib dipilih.',
            'role.in'             => 'Role tidak valid.',
        ]);

        User::create([
            'nama'          => $request->nama,
            'username'      => $request->username,
            'password_hash' => Hash::make($request->password),
            'role'          => $request->role,
            'status'        => 'aktif',
        ]);

        return redirect()->route('users.index')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $rules = [
            'nama'     => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:100', 'unique:users,username,' . $user->id, 'alpha_dash'],
            'role'     => ['required', 'in:admin,kasir,pemilik'],
            'status'   => ['required', 'in:aktif,pending,ditolak'],
        ];

        if ($request->filled('password')) {
            $rules['password'] = ['string', 'min:6', 'confirmed'];
        }

        $request->validate($rules, [
            'nama.required'       => 'Nama wajib diisi.',
            'username.required'   => 'Username wajib diisi.',
            'username.unique'     => 'Username sudah digunakan.',
            'username.alpha_dash' => 'Username hanya boleh huruf, angka, strip, dan underscore.',
            'role.required'       => 'Role wajib dipilih.',
            'role.in'             => 'Role tidak valid.',
            'password.min'        => 'Password minimal 6 karakter.',
            'password.confirmed'  => 'Konfirmasi password tidak cocok.',
        ]);

        $data = $request->only('nama', 'username', 'role', 'status');

        if ($request->filled('password')) {
            $data['password_hash'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('users.index')
            ->with('success', 'Pengguna berhasil diperbarui.');
    }

    public function approve(User $user): RedirectResponse
    {
        $user->update(['status' => 'aktif']);

        return redirect()->route('users.index')
            ->with('success', "Akun {$user->nama} ({$user->username}) telah DISETUJUI dan kini aktif.");
    }

    public function reject(User $user): RedirectResponse
    {
        $user->update(['status' => 'ditolak']);

        return redirect()->route('users.index')
            ->with('success', "Pendaftaran akun {$user->nama} telah DITOLAK.");
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return redirect()->route('users.index')
                ->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        if ($user->transactions()->count() > 0 || $user->stockLogs()->count() > 0) {
            return redirect()->route('users.index')
                ->with('error', 'Pengguna tidak dapat dihapus karena memiliki riwayat transaksi atau aktivitas stok.');
        }

        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }
}
