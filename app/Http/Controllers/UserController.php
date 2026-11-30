<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Anggota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Menampilkan daftar pengguna.
     */
    public function index(Request $request)
    {
        $users = User::with('anggota')
            ->when($request->filled('search'), function ($query) use ($request) {
                $keyword = $request->search;

                $query->where(function ($q) use ($keyword) {
                    $q->where('name', 'like', "%{$keyword}%")
                      ->orWhere('email', 'like', "%{$keyword}%");
                });
            })
            ->when($request->filled('role'), function ($query) use ($request) {
                $query->where('role', $request->role);
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('users.index', compact('users'));
    }

    /**
     * Menampilkan formulir tambah pengguna.
     */
    public function create()
    {
        $anggotas = Anggota::where('status', 'aktif')
            ->whereNull('user_id')
            ->orderBy('nama')
            ->get();

        return view('users.create', compact('anggotas'));
    }

    /**
     * Menyimpan pengguna baru.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],

            'role' => [
                'required',
                Rule::in(['admin', 'pengurus', 'user']),
            ],

            'anggota_id' => [
                'nullable',
                'required_if:role,user',
                'exists:anggota,id',
            ],

            'password' => [
                'required',
                'string',
                'min:12',
                'regex:/[a-z]/',
                'regex:/[A-Z]/',
                'regex:/[0-9]/',
                'regex:/[^a-zA-Z0-9]/',
                'confirmed',
            ],

            'is_active' => ['required', 'boolean'],
        ], [
            'password.min' =>
                'Password harus minimal 12 karakter.',

            'password.regex' =>
                'Password harus mengandung huruf kecil, huruf besar, angka, dan simbol.',

            'password.confirmed' =>
                'Konfirmasi password tidak cocok.',

            'anggota_id.required_if' =>
                'Pilih data anggota untuk akun dengan role User.',
        ]);

        // Pastikan anggota belum terhubung dengan akun lain.
        if ($data['role'] === 'user') {
            $anggota = Anggota::whereKey($data['anggota_id'])
                ->where('status', 'aktif')
                ->whereNull('user_id')
                ->first();

            if (! $anggota) {
                return back()
                    ->withInput($request->except(
                        'password',
                        'password_confirmation'
                    ))
                    ->withErrors([
                        'anggota_id' =>
                            'Anggota tidak tersedia atau sudah memiliki akun.',
                    ]);
            }
        }

        DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role' => $data['role'],
                'is_active' => (bool) $data['is_active'],
            ]);

            // Hubungkan akun dengan anggota jika role user.
            if ($data['role'] === 'user') {
                Anggota::whereKey($data['anggota_id'])
                    ->whereNull('user_id')
                    ->update([
                        'user_id' => $user->id,
                    ]);
            }
        });

        return redirect()
            ->route('users.index')
            ->with('success', 'User berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail pengguna.
     */
    public function show(User $user)
    {
        $user->load('anggota');

        return view('users.show', compact('user'));
    }

    /**
     * Menampilkan formulir edit pengguna.
     */
    public function edit(User $user)
    {
        $anggotas = Anggota::where('status', 'aktif')
            ->where(function ($query) use ($user) {
                $query->whereNull('user_id')
                    ->orWhere('user_id', $user->id);
            })
            ->orderBy('nama')
            ->get();

        return view('users.edit', compact('user', 'anggotas'));
    }

    /**
     * Memperbarui data pengguna.
     */
    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($user->id),
            ],

            'role' => [
                'required',
                Rule::in(['admin', 'pengurus', 'user']),
            ],

            'anggota_id' => [
                'nullable',
                'required_if:role,user',
                'exists:anggota,id',
            ],

            'password' => [
                'nullable',
                'string',
                'min:12',
                'regex:/[a-z]/',
                'regex:/[A-Z]/',
                'regex:/[0-9]/',
                'regex:/[^a-zA-Z0-9]/',
                'confirmed',
            ],

            'is_active' => ['required', 'boolean'],
        ], [
            'password.min' =>
                'Password harus minimal 12 karakter.',

            'password.regex' =>
                'Password harus mengandung huruf kecil, huruf besar, angka, dan simbol.',

            'password.confirmed' =>
                'Konfirmasi password tidak cocok.',

            'anggota_id.required_if' =>
                'Pilih data anggota untuk akun dengan role User.',
        ]);

        // Mencegah admin aktif terakhir kehilangan hak admin.
        $demotingLastAdmin =
            $user->role === 'admin'
            && $user->is_active
            && (
                $data['role'] !== 'admin'
                || ! (bool) $data['is_active']
            );

        if ($demotingLastAdmin) {
            $otherActiveAdmins = User::where('role', 'admin')
                ->where('is_active', true)
                ->whereKeyNot($user->id)
                ->exists();

            if (! $otherActiveAdmins) {
                return back()
                    ->withInput($request->except(
                        'password',
                        'password_confirmation'
                    ))
                    ->withErrors([
                        'role' =>
                            'Admin terakhir tidak boleh diturunkan rolenya atau dinonaktifkan.',
                    ]);
            }
        }

        // Pastikan anggota tidak terhubung dengan akun lain.
        if ($data['role'] === 'user') {
            $anggotaTersedia = Anggota::whereKey($data['anggota_id'])
                ->where('status', 'aktif')
                ->where(function ($query) use ($user) {
                    $query->whereNull('user_id')
                        ->orWhere('user_id', $user->id);
                })
                ->exists();

            if (! $anggotaTersedia) {
                return back()
                    ->withInput($request->except(
                        'password',
                        'password_confirmation'
                    ))
                    ->withErrors([
                        'anggota_id' =>
                            'Anggota sudah terhubung dengan akun lain atau tidak aktif.',
                    ]);
            }
        }

        DB::transaction(function () use ($data, $user) {
            $user->name = $data['name'];
            $user->email = $data['email'];
            $user->role = $data['role'];
            $user->is_active = (bool) $data['is_active'];

            // Password hanya diubah jika diisi.
            if (! empty($data['password'])) {
                $user->password = Hash::make($data['password']);
            }

            $user->save();

            // Lepaskan hubungan anggota sebelumnya.
            Anggota::where('user_id', $user->id)
                ->update(['user_id' => null]);

            // Hubungkan anggota baru jika role adalah user.
            if ($data['role'] === 'user') {
                Anggota::whereKey($data['anggota_id'])
                    ->whereNull('user_id')
                    ->update(['user_id' => $user->id]);
            }
        });

        // Logout jika pengguna menonaktifkan akunnya sendiri.
        if (
            $request->user()->is($user)
            && ! $user->is_active
        ) {
            auth()->logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('login')
                ->with(
                    'success',
                    'Akun dinonaktifkan dan Anda telah logout.'
                );
        }

        return redirect()
            ->route('users.index')
            ->with('success', 'Data user berhasil diperbarui.');
    }

    /**
     * Menghapus pengguna.
     */
    public function destroy(Request $request, User $user)
    {
        // Pengguna tidak boleh menghapus akunnya sendiri.
        if ($request->user()->is($user)) {
            return back()->with(
                'error',
                'Anda tidak dapat menghapus akun sendiri.'
            );
        }

        // Admin aktif terakhir tidak boleh dihapus.
        if (
            $user->role === 'admin'
            && $user->is_active
            && ! User::where('role', 'admin')
                ->where('is_active', true)
                ->whereKeyNot($user->id)
                ->exists()
        ) {
            return back()->with(
                'error',
                'Admin terakhir tidak boleh dihapus.'
            );
        }

        // Pengguna dengan riwayat transaksi tidak boleh dihapus.
        if (
            $user->simpananDibuat()->exists()
            || $user->simpananDiverifikasi()->exists()
        ) {
            return back()->with(
                'error',
                'User memiliki riwayat transaksi. Nonaktifkan akun, jangan hapus.'
            );
        }

        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('success', 'User berhasil dihapus.');
    }
}
