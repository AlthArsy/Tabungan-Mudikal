<?php

namespace App\Http\Controllers;

use App\Models\admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function showLoginForm()
    {
        return view('auth.Super');
    }
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        if (Auth::guard('admin')->attempt($credentials)) {
            $request->session()->regenerate();
            $user = Auth::guard('admin')->user();

            return redirect()->route('dashboard')
                ->with('success', 'Selamat datang, ' . $user->username . '!');
        }

        $admin = Admin::where('username', $credentials['username'])
            ->where('username', $credentials['username'])
            ->first();

        if ($admin && $admin->password && ! str_starts_with($admin->password, '$2y$') && hash_equals($admin->password, $credentials['password'])) {
            $admin->password = $credentials['password'];
            $admin->save();
            Auth::guard('admin')->login($admin);
            $request->session()->regenerate();

            return redirect()->route('dashboard')
                ->with('success', 'Selamat datang, ' . $admin->username . '!');
        }

        return back()->withErrors([
            'username' => 'Username atau Password salah',
        ])->onlyInput('username');
    }
    /**
     * Store a newly created resource in storage.
     */
    // public function dashboard()
    // {
    //     if (! session()->has('admin_id')) {
    //         return redirect('/superadmin')->withErrors(['username' => 'Silakan login dulu.']);
    //     }

    //     $Super = [
    //         'id' => session('admin_id'),
    //         'username' => session('admin_username'),
    //     ];

    //     return view('layouts.appa', compact('Super'));
    // }

    // logote main
    public function logout(Request $request)
    {
        $request->session()->forget(['admin_id', 'admin_username']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/superAdmin')->with('success', 'Anda telah logout.');
    }
}
