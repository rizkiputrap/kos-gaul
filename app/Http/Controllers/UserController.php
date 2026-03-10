<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function index()
    {
        $users = User::query()->orderBy('role')->orderBy('username')->paginate(15);

        return view('users.index', compact('users'));
    }

    public function create()
    {
        $roles = UserRole::cases();

        return view('users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'username' => ['required', 'string', 'max:255', 'unique:users,username'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'nama' => ['required', 'string', 'max:255'],
            'role' => ['required', 'in:'.implode(',', array_map(fn ($r) => $r->value, UserRole::cases()))],
        ]);

        User::create([
            'username' => $validated['username'],
            'password' => Hash::make($validated['password']),
            'nama' => $validated['nama'],
            'role' => $validated['role'],
            'aktif' => true,
        ]);

        return redirect()->route('users.index')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        $roles = UserRole::cases();

        return view('users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $rules = [
            'nama' => ['required', 'string', 'max:255'],
            'role' => ['required', 'in:'.implode(',', array_map(fn ($r) => $r->value, UserRole::cases()))],
            'aktif' => ['required', 'boolean'],
        ];
        if ($request->filled('password')) {
            $rules['password'] = ['confirmed', Password::defaults()];
        }

        $validated = $request->validate($rules);

        $user->nama = $validated['nama'];
        $user->role = $validated['role'];
        $user->aktif = (bool) $validated['aktif'];
        if ($request->filled('password')) {
            $user->password = Hash::make($validated['password']);
        }
        $user->save();

        return redirect()->route('users.index')->with('success', 'Pengguna berhasil diperbarui.');
    }
}
