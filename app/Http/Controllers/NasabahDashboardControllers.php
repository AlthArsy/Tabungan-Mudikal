<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Rekening;

class NasabahDashboardControllers extends Controller
{
    public function nasabah()
    {
        $nasabah = Auth::guard('nasabah')->user();
        $rekening = Rekening::where('id_siswa', $nasabah->id_siswa)->get();

        $data = [
            'title' => 'Dashboard',
            'active' => 'dashboard',
            'halaman' => 'Page',
        ];

        return view('layouts.apps', compact('nasabah', 'rekening')) ->with($data);
    }

    public function profil()
    {
        $nasabah = Auth::guard('nasabah')->user();
        return view('users.profile', compact('nasabah'));
    }
 
    public function updateProfile(Request $request)
    {
        $nasabah = Auth::guard('nasabah')->user();

        $request->validate([
            'username' => 'required|string|max:255',
            'email' => 'required|string|max:255',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $nasabah->username = $request->input('username');
        $nasabah->email = $request->input('email');

        if ($request->filled('password')) {
            $nasabah->password = bcrypt($request->input('password'));
        }

        /** **/
        $nasabah->save();

        return redirect()->route('nasabah.profil')->with('success', 'Profil berhasil diperbarui.');
    }
}
