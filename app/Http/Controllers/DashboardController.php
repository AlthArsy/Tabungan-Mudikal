<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Siswa;
use App\Models\Rekening;
use App\Models\Transaksi;
use Illuminate\Support\Facades\DB;
use App\Models\UserPetugas;
 

class DashboardController extends Controller
{
    public function index()
    {   
        $admin = Auth::guard('admin')->user();
        $petugas = Auth::guard('petugas')->user();
        $nasabah = Auth::guard('nasabah')->user();
        $rekening = $nasabah ? Rekening::where('id_siswa', $nasabah->id_siswa)->get() : null;

        $data = [
            'title' => 'Dashboard',
            'active' => 'dashboard',
            'halaman' => 'Page',
        ];    

        $saldoJurusan = Rekening::join('siswa', 'rekening.id_siswa', '=', 'siswa.id_siswa')
            ->selectRaw('siswa.jurusan, SUM(rekening.saldo) as total_saldo')
            ->groupBy('siswa.jurusan')
            ->pluck('total_saldo', 'siswa.jurusan');

        $perlab = ['RPL', 'TITL', 'TKR', 'TBO', 'TP', 'TSM'];
        $perval = [
            (int) $saldoJurusan->get('RPL', 0),
            (int) $saldoJurusan->get('TITL', 0),
            (int) $saldoJurusan->get('TKR', 0),
            (int) $saldoJurusan->get('TBO', 0),
            (int) $saldoJurusan->get('TP', 0),
            (int) $saldoJurusan->get('TSM', 0),
        ];

        $banyakTrasaksi = Transaksi::join('rekening', 'transaksi.id_rekening', '=', 'rekening.id_rekening')
            ->join('siswa', 'rekening.id_siswa', '=', 'siswa.id_siswa')
            ->selectRaw('siswa.jurusan, COUNT(transaksi.id_transaksi) as total_transaksi')
            ->groupBy('siswa.jurusan')
            ->pluck('total_transaksi', 'siswa.jurusan');
        
        $pielab = ['RPL', 'TITL', 'TKR', 'TBO', 'TP', 'TSM'];
        $pieval = [
            (int) $banyakTrasaksi->get('RPL', 0),
            (int) $banyakTrasaksi->get('TITL', 0),
            (int) $banyakTrasaksi->get('TKR', 0),
            (int) $banyakTrasaksi->get('TBO', 0),
            (int) $banyakTrasaksi->get('TP', 0),
            (int) $banyakTrasaksi->get('TSM', 0),
        ];

        return view('layouts.app', compact('admin', 'petugas', 'nasabah', 'rekening', 'perlab', 'perval', 'pielab', 'pieval')) ->with($data);
    }

    public function profil()
    {   
        $admin = Auth::guard('admin')->user();
        $petugas = Auth::guard('petugas')->user();
        $nasabah = Auth::guard('nasabah')->user();
        return view('users.profile', compact('petugas', 'admin', 'nasabah'));
    }

    public function updateProfile(Request $request)
    {
        $petugas = Auth::guard('petugas')->user();

        $request->validate([
            'nis' => 'required|string|max:10',
            'nama' => 'required|string|max:255',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $petugas->nis = $request->input('nis');
        $petugas->nama = $request->input('nama');

        if ($request->filled('password')) {
            $petugas->password = bcrypt($request->input('password'));
        }

        /** **/
        $petugas->save();

        return redirect()->route('petugas.profil')->with('success', 'Profil berhasil diperbarui.');
    }

    public function dash()
    {
        $admin = Auth::guard('admin')->user();

        $data = [
            'title' => 'Dashboard',
            'active' => 'dashboard',
            'halaman' => 'Page',
        ];    

        $saldoJurusan = Rekening::join('siswa', 'rekening.id_siswa', '=', 'siswa.id_siswa')
            ->selectRaw('siswa.jurusan, SUM(rekening.saldo) as total_saldo')
            ->groupBy('siswa.jurusan')
            ->pluck('total_saldo', 'siswa.jurusan');

        $perlab = ['RPL', 'TITL', 'TKR', 'TBO', 'TP', 'TSM'];
        $perval = [
            (int) $saldoJurusan->get('RPL', 0),
            (int) $saldoJurusan->get('TITL', 0),
            (int) $saldoJurusan->get('TKR', 0),
            (int) $saldoJurusan->get('TBO', 0),
            (int) $saldoJurusan->get('TP', 0),
            (int) $saldoJurusan->get('TSM', 0),
        ];

        $banyakTrasaksi = Transaksi::join('rekening', 'transaksi.id_rekening', '=', 'rekening.id_rekening')
            ->join('siswa', 'rekening.id_siswa', '=', 'siswa.id_siswa')
            ->selectRaw('siswa.jurusan, COUNT(transaksi.id_transaksi) as total_transaksi')
            ->groupBy('siswa.jurusan')
            ->pluck('total_transaksi', 'siswa.jurusan');
        
        $pielab = ['RPL', 'TITL', 'TKR', 'TBO', 'TP', 'TSM'];
        $pieval = [
            (int) $banyakTrasaksi->get('RPL', 0),
            (int) $banyakTrasaksi->get('TITL', 0),
            (int) $banyakTrasaksi->get('TKR', 0),
            (int) $banyakTrasaksi->get('TBO', 0),
            (int) $banyakTrasaksi->get('TP', 0),
            (int) $banyakTrasaksi->get('TSM', 0),
        ];

        return view('layouts.appa', compact('admin', 'perlab', 'perval', 'pielab', 'pieval')) ->with($data);
    }

    public function profils()
    {
        $admin = Auth::guard('admin')->user();
        return view('users.profile', compact('admin'));
    }

    public function updateProfiles(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        $request->validate([
            'username' => 'required|string|max:255',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $admin->username = $request->input('username');

        if ($request->filled('password')) {
            $admin->password = bcrypt($request->input('password'));
        }

        /** **/
        $admin->save();

        return redirect()->route('admin.profil')->with('success', 'Profil berhasil diperbarui.');
    }

}
