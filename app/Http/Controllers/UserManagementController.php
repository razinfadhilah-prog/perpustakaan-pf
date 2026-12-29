<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserManagementController extends Controller
{
    public function index()
    {
        $users = DB::table('users')->orderBy('name')->paginate(10);
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8',
            'role' => 'required|in:admin,pengelola,anggota',
        ]);

        DB::table('users')->insert([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', 'Akun pengguna berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $user = DB::table('users')->find($id);
        abort_if(!$user, 404);

        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = DB::table('users')->find($id);
        abort_if(!$user, 404);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($id)],
            'password' => 'nullable|string|min:8',
            'role' => 'required|in:admin,pengelola,anggota',
        ]);

        if ($user->role === 'admin' && $data['role'] !== 'admin') {
            $jumlahAdmin = DB::table('users')->where('role', 'admin')->count();

            if ($jumlahAdmin <= 1) {
                return back()->withErrors([
                    'role' => 'Tidak dapat mengubah role karena sistem harus memiliki minimal satu Admin.'
                ])->withInput();
            }
        }

        $update = [
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $data['role'],
            'updated_at' => now(),
        ];

        if (!empty($data['password'])) {
            $update['password'] = Hash::make($data['password']);
        }

        DB::table('users')->where('id', $id)->update($update);

        return redirect()->route('admin.users.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $user = DB::table('users')->find($id);
        abort_if(!$user, 404);

        if ((int) $user->id === (int) auth()->id()) {
            return back()->with('error', 'Kamu tidak dapat menghapus akun yang sedang digunakan.');
        }

        if ($user->role === 'admin') {
            $jumlahAdmin = DB::table('users')->where('role', 'admin')->count();

            if ($jumlahAdmin <= 1) {
                return back()->with('error', 'Admin terakhir tidak dapat dihapus.');
            }
        }

        DB::table('users')->where('id', $id)->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'Akun pengguna berhasil dihapus.');
    }
}
