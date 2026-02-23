<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Ticket;
use App\Models\Response;

class ResponseController extends Controller {
  public function store(Request $request, Ticket $ticket) {
    // Validasi input, memastikan pesan tidak kosong
    $request->validate(['message' => 'required']);
    
    // Cek apakah pengguna adalah 'user' dan mencoba membalas tiket milik orang lain
    if (Auth::user()->role == 'user' && $ticket->user_id !== Auth::id()) {
      abort(403); // Menghentikan eksekusi dan menampilkan error 403 (Forbidden)
    }
    
    // Menyimpan balasan ke dalam database
    Response::create([
      'ticket_id' => $ticket->id, // Menghubungkan balasan dengan tiket yang bersangkutan
      'user_id' => Auth::id(), // Menghubungkan balasan dengan pengguna yang mengirim
      'message' => $request->message, // Menyimpan isi pesan dari pengguna
    ]);
    
    // Redirect kembali ke halaman detail tiket dengan pesan sukses
    return redirect()->route('tickets.show', $ticket)->with('success', 'Balasan dikirim.');
  }
}