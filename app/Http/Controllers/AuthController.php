<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;


class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLogin() {
        return view('auth.login');
    }

    // Proses validasi login
    public function login(Request $request) {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('home'); // Arahkan ke halaman utama setelah login
        }

        return back()->withErrors(['email' => 'Email atau password salah.']);
    }
// Menampilkan halaman register
public function showRegister() {
    return view('auth.register');
}

// Proses registrasi user baru
public function register(Request $request) {
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => 'required|string|min:6|confirmed', // Melibatkan password_confirmation
    ]);

    // Membuat user biasa (role otomatis 'user' sesuai default migration)
    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
    ]);

    // Otomatis login setelah berhasil daftar
    Auth::login($user);

    return redirect()->route('home')->with('success', 'Akun berhasil dibuat!');
}
    // Proses logout
    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }

    // Menampilkan profil user
public function showAccount() {
    return view('account', ['user' => auth()->user()]);
}

// Mengupdate data identitas user
public function updateAccount(Request $request) {
    $user = auth()->user();
    
    $request->validate([
        'name' => 'required|string|max:255',
        'age' => 'nullable|integer|min:10|max:100',
        'phone_number' => 'nullable|string|max:20',
    ]);

    $user->update([
        'name' => $request->name,
        'age' => $request->age,
        'phone_number' => $request->phone_number,
    ]);

    return redirect()->back()->with('success', 'Identitas profil Anda berhasil diperbarui!');
}
}