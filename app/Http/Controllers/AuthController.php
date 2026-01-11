<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User; // Pastikan hanya menggunakan Model User
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin() 
    { 
        return view('auth.login'); 
    }

    public function showRegister() 
    { 
        return view('auth.register'); 
    }

    public function register(Request $request) 
    {
        // Menyimpan data ke tabel 'users'
        $user = User::create([
            'nim' => $request->nim,
            'kode_prodi' => $request->kode_prodi,
            'name' => $request->name,
            'jk' => $request->jk,
            'jabatan' => $request->jabatan,
            'no_tlpn' => $request->no_tlpn,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user', 
        ]);

        return redirect()->route('login')->with('success', 'Pendaftaran berhasil! Silakan login.');
    }

    public function login(Request $request) 
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            // Pengecekan role setelah berhasil login
            if (Auth::user()->role == 'admin') {
                return redirect()->route('admin.dashboard');
            }
            
            return redirect()->route('user.index');
        }

        return back()->with('error', 'Email atau Password salah!');
    }

    public function logout(Request $request) 
    {
        Auth::logout();
        
        // Menghapus session agar benar-benar keluar
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}