<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rekening;
use App\Models\Siswa;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class RekeningController extends Controller
{
// data main
    public function rekening()
    {
        $petugas = Auth::guard('petugas')->user();

        $rekening = Rekening::with('siswa')->latest()->get();
        return view('data.data_rekening', compact('rekening', 'petugas'));
    }

// //petugas main Input
//     public function input()
//     {
//         $petugas = Auth::guard('petugas')->user();
//         $siswa = Siswa::whereDoesntHave('rekening')->orderBy('nama')->get();
//         return view('input.input_rekening', compact('petugas', 'siswa'));
//     }

// // public function cariNis(Request $request)
//     // {
//     //     $keyword = $request->query('q');

//     //     $siswa = Siswa::whereDoesntHave('rekening')
//     //         ->where('nis', 'like', $keyword . '%')
//     //         ->select('id_siswa', 'nis', 'nama')
//     //         ->limit(10)
//     //         ->get();

//     //     return response()->json($siswa);
//     // }

//     public function push(Request $request)
//     {
//         $request->validate([
//             'id_siswa' => 'required|exists:siswa,id_siswa|unique:rekening,id_siswa',
//             'username' => 'required|string|max:255|unique:rekening,username',
//             'email' => 'required|string|email|max:255|unique:rekening,email',
//             'password' => 'required|string|min:8',
//         ]);
    
//         Rekening::create([$request->only('id_siswa', 'username', 'email', 'password'), 'tahun_daftar' => now()->toDateString()]);

//         return redirect()->route('data.data_rekening')->with('success', 'Rekening berhasil ditambahkan');
//     }

//  Input Penguna
    public function idex()
    {
        $petugas = Auth::guard('petugas')->user();
        $siswa = Siswa::whereDoesntHave('rekening')->orderBy('nama')->get();
        return view('auth.rekeinig_put', compact('petugas', 'siswa'));
    }

    public function cariNis(Request $request)
    {
        $keyword = $request->query('q');

        $siswa = Siswa::whereDoesntHave('rekening')
            ->where('nis', 'like', $keyword . '%')
            ->select('id_siswa', 'nis', 'nama')
            ->limit(10)
            ->get();

        return response()->json($siswa);
    }

    public function plus(Request $request)
    {
        $request->validate([
            'id_siswa' => 'required|exists:siswa,id_siswa|unique:rekening,id_siswa',
            'username' => 'required|string|max:255|unique:rekening,username',
            'email' => 'required|string|email|max:255|unique:rekening,email',
            'password' => 'required|string|min:8',
        ]);
    
        Rekening::create([
            ...$request->only('id_siswa', 'username', 'email', 'password'),
            'tahun_daftar' => now()->toDateString(),
        ]);
    
        return redirect()
            ->route('nasalogin')
            ->with('success', 'Rekening berhasil ditambahkan');
    }
    
// LOGIN MAIN

    public function LoginNas()
    {
        return view('auth.nasabah');
    } 
    public function Naig(Request $request)
    {
        $request->validate([
            'identifier' => 'required|string',
            'password' => 'required|string',
        ]);

        $rekening = Rekening::where('username', $request->identifier)
            ->orWhereHas('siswa', function ($q) use ($request) {
                $q->where('nis', $request->identifier);
            })
            ->first();

        if ($rekening && Hash::check($request->password, $rekening->password)) {
            Auth::guard('nasabah')->login($rekening);
            $request->session()->regenerate();

            return redirect()->route('dashboard')->with('success', 'Selamat datang, ' . $rekening->username . '!');
        }

        return back()->withErrors([
            'identifier' => 'Nis/Username atau Password salah',
        ])->onlyInput('identifier');
    }

    public function Dhc()
    {
        if (! session()->has('siswa_id')) {
            return redirect('/')->withErrors(['username' => 'Silakan login dulu.']);
        }

        $petugas = [
            'id' => session('siswa_id'),
            'username' => session('siswa_username'),
        ];

        return view('layouts.apps', compact('petugas'));
    }


    public function edit($id_rekening)
    {
        $rekening = Rekening::with('siswa')->findOrFail($id_rekening);
        return view('edit.edit_rekening', compact('rekening'));
    }

    public function update(Request $request, $id_rekening)
    {
        $rekening = Rekening::findOrFail($id_rekening);

        $request->validate([
            'username' => 'required|string|max:255',
            'email' => [
                'required', 'string', 'email', 'max:255',
                Rule::unique('rekening', 'email')->ignore($id_rekening, 'id_rekening'),
            ],
            'password' => 'nullable|string|min:8',
            'tahun_daftar' => 'required|date',
        ], [
            'email.unique' => 'Email ini sudah ada.',
        ]);

        $data = $request->only('username', 'email', 'tahun_daftar');

        if ($request->filled('password')) {
            $data['password'] = $request->password;
        }

        $rekening->update($data);

        return redirect()->route('data.data_rekening')->with('success', 'Rekening berhasil diperbarui');
    }

    public function remove($id_rekening)
    {
        Rekening::findOrFail($id_rekening)->delete();

        return redirect()->route('data.data_rekening')->with('success', 'Rekening berhasil dihapus');
    }

    public function indec()
    {
        $petugas = Auth::guard('petugas')->user();
        $siswa = Siswa::whereDoesntHave('rekening')->orderBy('nama')->get();
        return view('input.input_rekening', compact('petugas', 'siswa'));
    }

    public function cariNiss(Request $request)
    {
        $keyword = $request->query('q');

        $siswa = Siswa::whereDoesntHave('rekening')
            ->where('nis', 'like', $keyword . '%')
            ->select('id_siswa', 'nis', 'nama')
            ->limit(10)
            ->get();

        return response()->json($siswa);
    }

    public function post(Request $request)
    {
        $request->validate([  
            'id_siswa' => 'required|exists:siswa,id_siswa|unique:rekening,id_siswa',
            'username' => 'required|string|max:255|unique:rekening,username',
            'email' => 'required|string|email|max:255|unique:rekening,email',
            'password' => 'required|string|min:8',
        ]);
    
        Rekening::create([
            ...$request->only('id_siswa', 'username', 'email', 'password'),
            'tahun_daftar' => now()->toDateString(),
        ]);
    
        return redirect()->route('data.data_rekening')->with('success', 'Rekening berhasil ditambahkan');
    }
    

}
