<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\SiswaImport;



class SiswaController extends Controller
{
    public function form()
    {
        return view('siswa.import');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:ods,xlsx,xls',
        ]);

        $import = new SiswaImport;
        Excel::import($import, $request->file('file'));

        // dd($import->failures()->map(fn($f) => [
        //     'baris' => $f->row(),
        //     'kolom' => $f->attribute(),
        //     'error' => $f->errors(),
        //     'nilai' => $f->values(),
        // ]));
        if ($import->failures()->isNotEmpty()) {
            $errors = $import->failures()->map(function ($f) {
                return "Baris {$f->row()}: " . implode(', ', $f->errors());
            })->implode(' | ');

            return back()->with('error', $errors);
        }

        return redirect()->route('data.data_siswa')->with('success', 'Data siswa berhasil diimpor.');
    }

    public function siswa()
    {
        $petugas = Auth::guard('petugas')->user();

        $siswa = Siswa::all();
        return view('data.data_siswa', compact('siswa', 'petugas'));
    }
 
    public function input()
    {
        $petugas = Auth::guard('petugas')->user();
        return view('input.input_siswa', compact('petugas'));
    }

    public function kelas()
    {
        return view('auth.input');
    }

    public function push(Request $request)
    {
        $request->validate([
            'nis' => 'required|string|max:18',
            'nama' => 'required|string|max:255',
            'jurusan' => 'required|string|max:255',
        ]);

        Siswa::create($request->only('nis', 'nama', 'jurusan'));
        return redirect()->route('data.data_siswa')->with('success', 'Siswa berhasil ditambahkan');
    }

    public function edit($id_siswa)
    {
        $siswa = Siswa::findOrFail($id_siswa);
        return view('edit.edit_siswa', compact('siswa'));
    }

    public function update(Request $request, $id_siswa)
    {
        $request->validate([
            'nis' => [
                'required', 'string', 'max:18',
                Rule::unique('siswa', 'nis')->ignore($id_siswa, 'id_siswa'),
            ],
            'nama' => 'required|string|max:255',
            'jurusan' => 'required|string|max:255',
        ], [
            'nis.unique' => 'Nis ini sudah di gunakan oleh siswa lain',
        ]);

        $siswa = Siswa::findOrFail($id_siswa);
        $siswa->update($request->only('nis', 'nama', 'jurusan'));

        return redirect()->route('data.data_siswa')->with('success', 'Siswa berhasil diperbarui');
    }

    public function remove($id_siswa)
    {
        $siswa = Siswa::findOrFail($id_siswa);
        $siswa->delete();
    
        return redirect()->route('data.data_siswa')->with('success', 'Siswa berhasil dihapus');
    }

}