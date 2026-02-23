<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Ticket;

class TicketController extends Controller {
  
  public function index() {
    // Menentukan judul halaman
    $title = 'Daftar Ticket';
    // Mengecek peran pengguna dan mengambil data tiket sesuai peran
    $tickets = Auth::user()->role == 'admin'
    // Jika admin, mengambil semua tiket dengan relasi user
      ? Ticket::with('user')->orderBy('status', 'asc')->get()
      // Jika bukan admin, hanya mengambil tiket milik pengguna
      : Ticket::where('user_id', Auth::id())->orderBy('status', 'asc')->get();
      
    // Menampilkan halaman daftar tiket dengan data tiket
    return view('tickets.index', compact('title','tickets'));
  }
  
  public function create() {
    $title = 'Buat Tiket';
    return view('tickets.create', compact('title'));
  }

  public function store(Request $request) {
    // Validasi input dari pengguna
    $request->validate([
      // Kolom title wajib diisi dan maksimal 255 karakter
      'title' => 'required|max:255',
      // Kolom description wajib diisi
      'description' => 'required',
      // Kolom photo, harus berupa gambar dengan format tertentu dan ukuran maksimal 2MB
      'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);
    
    $photoPath = null;
    
    if ($request->hasFile('photo')) {
      // simpan ke storage/app/public/tickets
      $photoPath = $request->file('photo')->store('tickets', 'public');
    }
    
    // Menyimpan tiket baru ke dalam database
    Ticket::create([
      // Mengambil ID pengguna yang sedang login
      'user_id' => Auth::id(),
      // Menyimpan title dari input user
      'title' => $request->title,
      // Menyimpan description dari input user
      'description' => $request->description,
      // Menyimpan path foto jika ada
      'photo' => $photoPath,
    ]);
    
    // Redirect kembali ke halaman daftar tiket dengan pesan sukses
    return redirect()->route('tickets.index')->with('success', 'Tiket berhasil dibuat.');
  }

  public function show(Ticket $ticket) {
    $title = 'Detail Tiket';
    /* Jika pengguna adalah 'user' dan
    tiket bukan miliknya, tampilkan error 403 (Forbidden) */
    if (Auth::user()->role == 'user' &&
    $ticket->user_id !== Auth::id()) {
      // Menghentikan eksekusi dan menampilkan error 403
      abort(403);
    }
    
    // Menampilkan halaman detail tiket dengan data tiket yang dipilih
    return view('tickets.show', compact('title','ticket'));
  }

  public function updateStatus(Request $request, Ticket $ticket) {
    // Memastikan hanya admin yang dapat memperbarui status tiket
    if (Auth::user()->role !== 'admin') {
      abort(403); // Jika bukan admin, tampilkan error 403 (Forbidden)
    }
    
    // Memperbarui status tiket dengan nilai yang dikirim dari form
    $ticket->update(['status' => $request->status]);
    
    // Redirect kembali ke daftar tiket dengan pesan sukses
    return redirect()->route('tickets.index')->with('success', 'Status tiket diperbarui.');
  }
}