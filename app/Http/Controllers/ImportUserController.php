<?php

namespace App\Http\Controllers;

use Maatwebsite\Excel\Facades\Excel;
use App\Imports\UsersImport;

class ImportUserController extends Controller
{
    public function form()
    {
        $tahunAjaran = TahunAjaran::all(); // sesuaikan sm model tahun ajaran lo
        return view('user.import', compact('tahunAjaran'));
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:ods,xlsx,xls',
            'tahun_ajaran_id' => 'required|exists:tahun_ajaran,id',
        ]);

        Excel::import(new UsersImport($request->tahun_ajaran_id), $request->file('file'));

        return back()->with('success', 'User berhasil diimport.');
    }

    public function contoh()
    {
        return response()->download(storage_path('app/templates/contoh_import_user.ods'));
    }
}
?>