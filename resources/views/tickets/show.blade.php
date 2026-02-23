@extends('layouts.app')

@section('content')
<article>
  <header>
    <!-- Menampilkan judul tiket -->
    <h2>{{ $ticket->title }}</h2>
    <!-- Menampilkan status tiket -->
    <p>Status: <strong>{{ $ticket->status }}</strong></p>
  </header>
  
  <section>
    <!-- Menampilkan deskripsi tiket -->
    <p>Deskripsi: {{ $ticket->description }}</p>
    
    @if($ticket->photo)
    <p>Foto Pendukung:</p>
    <img
    src="{{ asset('storage/' . $ticket->photo) }}"
      alt="Foto tiket"
      style="max-width: 420px; height: auto; border: 1px solid #ccc; padding: 4px;"
    >
  @endif
  </section>

  <!-- Daftar respon dari user dan admin -->
  <section>
    <h3>Balasan</h3>
    <!-- Mengecek apakah ada balasan pada tiket -->
    @if ($ticket->responses->isEmpty())
    <p>Belum ada balasan.</p> <!-- Jika tidak ada balasan, tampilkan pesan ini -->
    @else
    <table>
      <!-- Looping semua balasan yang terkait dengan tiket -->
      @foreach ($ticket->responses as $response)
      <tr>
        <!-- Menampilkan nama pengguna yang memberikan balasan -->
        <td><strong>{{ $response->user->name }}</strong></td>
        <td>:</td>
        <!-- Menampilkan isi pesan balasan -->
        <td>{{ $response->message }}</td>
      </tr>
      @endforeach
    </table>
    @endif
  </section>
  @if($ticket->status !== 'selesai')
    <!-- Form untuk mengirim balasan (hanya untuk admin atau pemilik tiket) -->
    @if(auth()->user()->role == 'admin' || auth()->id() == $ticket->user_id)
    <section>
      <h3>Kirim Balasan</h3>
      <!-- Formulir untuk mengirim balasan terkait tiket -->
      <form method="POST" action="{{ route('responses.store', $ticket) }}">
        @csrf
        <table>
          <tr>
            <td><label for="message">Pesan:</label></td>
          </tr>
          <tr>
            <!-- Input textarea untuk mengetik balasan -->
            <td><textarea id="message" name="message" required></textarea></td>
          </tr>
          <tr>
            <td colspan="2" align="right">
              <!-- Tombol untuk mengirim balasan -->
              <button type="submit">Kirim Balasan</button>
            </td>
          </tr>
        </table>
      </form>
    </section>
    @endif
  @else
  <hr>
  <p style="color: red;"><strong>Tiket ini telah ditutup. Anda tidak dapat mengirim balasan.</strong></p>
  @endif
</article>
@endsection