<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller {
  public function showRegisterForm() {
    $title = 'Register';
    return view('auth.register', compact('title'));
  }
  
  public function register(Request $request) {
    // Validasi input yang diterima dari form registrasi
    $request->validate([
      // Nama wajib diisi dan maksimal 255 karakter
      'name'     => 'required|max:255',
      // Username wajib diisi, maksimal 255 karakter, dan harus unik dalam tabel users
      'username' => 'required|max:255|unique:users',
      /* Password wajib diisi, minimal 6 karakter,
      maksimal 32 karakter, dan harus dikonfirmasi dengan 'password_confirmation' */
      'password' => 'required|min:6|max:32|confirmed', 
    ]);

    // Membuat pengguna baru di database
    $user = User::create([
      // Menyimpan nama pengguna
      'name' => $request->name,
      // Menyimpan username pengguna
      'username' => $request->username,
      // Mengenkripsi password sebelum disimpan
      'password' => bcrypt($request->password),
    ]);
    
    // Mengarahkan pengguna ke halaman login dengan pesan sukses
    return redirect()->route('login')->with('success', 'Registrasi berhasil!');
  }

  public function showLoginForm() {
    $title = 'Login';
    return view('auth.login', compact('title'));
  }

  public function login(Request $request) {
    // Mengambil hanya input 'username' dan 'password' dari request
    $credentials = $request->only('username', 'password');

    // Mencoba melakukan autentikasi dengan data yang diberikan
    if (Auth::attempt($credentials)) {
      // Jika berhasil, regenerasi session untuk mencegah session fixation attack
      $request->session()->regenerate();
      // Redirect ke halaman tiket
      return redirect()->route('tickets.index');
    }
    
    // Jika autentikasi gagal, kembali ke halaman sebelumnya dengan pesan error
    return back()->withErrors(['username' => 'Username atau password salah']);
  }

  public function logout(Request $request) {
    // Melakukan proses logout pengguna yang sedang login
    Auth::logout();
    // Menghapus semua sesi pengguna untuk mencegah sesi yang masih aktif setelah logout
    $request->session()->invalidate();
    // Menghasilkan kembali token sesi baru untuk menghindari serangan CSRF
    $request->session()->regenerateToken();
    // Redirect ke halaman login dengan pesan sukses
    return redirect()->route('login')->with('success', 'Logout berhasil.');
  }
}