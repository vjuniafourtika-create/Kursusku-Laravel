<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserManagementController extends Controller
{
    // Menampilkan daftar pengguna.
    public function index()
    {
        $users = User::orderBy('created_at', 'desc')->paginate(10);

        return view('users.index', compact('users'));
    }

    // Menampilkan formulir tambah pengguna.
    public function create()
    {
        return view('users.create');
    }

    // Menyimpan pengguna baru.
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in(['admin', 'operator'])],
        ]);

        User::create($data);

        return redirect()
            ->route('users.index')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    // Menampilkan detail pengguna.
    public function show(string $id)
    {
        $user = User::findOrFail($id);

        return view('users.show', compact('user'));
    }

    // Menampilkan formulir edit pengguna.
    public function edit(string $id)
    {
        $user = User::findOrFail($id);

        return view('users.edit', compact('user'));
    }

    // Memperbarui data pengguna.
    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        $data = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->getKey()),
            ],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in(['admin', 'operator'])],
        ]);

        // Mencegah pengguna mengubah role akunnya sendiri.
        $currentUserId = $request->user()->getAuthIdentifier();

        if (
            (string) $currentUserId === (string) $user->getKey()
            && $data['role'] !== 'admin'
        ) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Anda tidak dapat mengubah role akun sendiri menjadi Operator.');
        }

        // Password lama tetap digunakan jika kolom password kosong.
        if (empty($data['password'])) {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()
            ->route('users.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    // Menghapus pengguna.
    public function destroy(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        // Mencegah pengguna menghapus akun sendiri.
        $currentUserId = $request->user()->getAuthIdentifier();

        if ((string) $currentUserId === (string) $user->getKey()) {
            return redirect()
                ->route('users.index')
                ->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        // Mencegah penghapusan Admin terakhir.
        if ($user->role === 'admin') {
            $totalAdmin = User::where('role', 'admin')->count();

            if ($totalAdmin <= 1) {
                return redirect()
                    ->route('users.index')
                    ->with('error', 'Admin terakhir tidak dapat dihapus.');
            }
        }

        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }
}
