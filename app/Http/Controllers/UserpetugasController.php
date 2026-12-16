<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User_petugas;
use Illuminate\Validation\Rule;

class UserpetugasController extends Controller
{
    // data nya
    public function petugas() {
        $admin = Auth::guard('admin')->user();
        $petugas = User_petugas::all();
        return view('data.data_petugas', compact('petugas', 'admin'));
    }


    // login main
    public function showLoginForm()
    {
        return view('auth.adminlog');
    }
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'nis' => 'required|string',
            // 'username' => 'required|string',
            'password' => 'required|string',
        ]);

        if (Auth::guard('petugas')->attempt($credentials)) {
            $request->session()->regenerate();
            $user = Auth::guard('petugas')->user();

            return redirect()->route('dashboard')
                ->with('success', 'Selamat datang, ' . $user->nama . '!');
        }

        $petugas = User_petugas::where('nis', $credentials['nis'])
            // ->where('username', $credentials['username'])
            ->first();

        if ($petugas && $petugas->password && ! str_starts_with($petugas->password, '$2y$') && hash_equals($petugas->password, $credentials['password'])) {
            $petugas->password = $credentials['password'];
            $petugas->save();
            Auth::guard('petugas')->login($petugas);
            $request->session()->regenerate();

            return redirect()->route('dashboard')
                ->with('success', 'Selamat datang, ' . $petugas->nama . '!');
        }

        return back()->withErrors([
            'nis' => 'Nis atau Password salah',
        ])->onlyInput('nis');
    }

    // dashboard main
    public function dashboard()
    {
        if (! session()->has('petugas_id')) {
            return redirect('/logpe')->withErrors(['nama' => 'Silakan login dulu.']);
        }

        $petugas = [
            'id' => session('petugas_id'),
            'nama' => session('petugas_nama'),
        ];

        return view('layouts.app', compact('petugas'));
    }

    // tamabah user main
    public function input()
    {
        return view('input.create');
    }

    public function tambah(Request $request)
    {
        $request->validate([
            'nis' => 'required|string|max:10|unique:user_petugas,nis',
            'nama' => 'required|string|max:255|unique:user_petugas,nama',
            'password' => 'required|string|min:8',
        ]);

        User_petugas::create($request->only('nis', 'nama', 'password'));
        return redirect()->route('data.data_petugas')->with('success', 'Petugas berhasil ditambahkan.');
    }

    public function edit($id_user_petugas)
    {
        $petugas = User_petugas::findOrFail($id_user_petugas);
        return view('edit.edit_petugas', compact('petugas'));
    }

    public function update(Request $request, $id_user_petugas)
    {
        $petugas = User_petugas::findOrFail($id_user_petugas);

        $request->validate([
            'nis' => [
                'required', 'string', 'max:18',
                Rule::unique('user_petugas', 'nis')->ignore($id_user_petugas, 'id_user_petugas'),
            ],
            'nama' => 'required|string|max:255',
            'password' => 'nullable|string|min:8',
        ], [
            'nis.unique' => 'Nis ini sudah di gunakan oleh siswa lain',
        ]);

        $data = $request->only('nis', 'nama');

        if ($request->filled('password')) {
            $data['password'] = $request->password;
        }

        $petugas->update($data);

        return redirect()->route('data.data_petugas')->with('success', 'Petugas berhasil diperbarui');
    }

    public function remove($id_user_petugas)
    {
        User_petugas::findOrFail($id_user_petugas)->delete();
    
        return redirect()->route('data.data_petugas')->with('success', 'Petugas berhasil dihapus');
    }

}
