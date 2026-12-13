<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Member;

class AuthController extends Controller
{
    // Halaman Login Utama (Tab Anggota & Tab Admin)
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('member.index');
        }
        if (session()->has('member_id')) {
            return redirect()->route('member.my_card');
        }
        return view('auth.login');
    }

    // 1. Proses Login Admin (Email & Password)
   public function login(Request $request)
{
    $credentials = $request->validate([
        'email'    => 'required|email',
        'password' => 'required',
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();

        // GANTI TUJUAN REDIRECT KE DASHBOARD:
        return redirect()->route('admin.dashboard');
    }

    return back()->withErrors([
        'email' => 'Email atau password yang dimasukkan salah.',
    ])->onlyInput('email');
}

    // 2. Proses Cek KTA Anggota (NIK & Tanggal Lahir)
    public function loginMember(Request $request)
    {
        $request->validate([
            'nik'           => 'required|string',
            'tanggal_lahir' => 'required|date',
        ]);

        $member = Member::where('nik', $request->nik)
                        ->where('tanggal_lahir', $request->tanggal_lahir)
                        ->first();

        if (!$member) {
            return back()->withErrors([
                'member_error' => 'Data tidak ditemukan! Pastikan NIK dan Tanggal Lahir sesuai.',
            ])->withInput();
        }

        // Simpan session login anggota
        session(['member_id' => $member->id]);

        return redirect()->route('member.my_card');
    }

    // Logout untuk Admin & Anggota
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->forget('member_id');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.dashboard');
    }
}