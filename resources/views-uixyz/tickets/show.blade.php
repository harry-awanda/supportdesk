@extends('layouts.app')

@section('content')
<div class="card">
  <div class="card-header bg-primary text-white">
    <h2 class="mb-0">{{ $ticket->title }}</h2>
  </div>
  <div class="card-body">
    <p><strong>Status:</strong> <span class="badge bg-info">{{ $ticket->status }}</span></p>
    <p><strong>Deskripsi:</strong> {{ $ticket->description }}</p>
  </div>
</div>

<div class="mt-4">
  <h3>Balasan</h3>
  @if ($ticket->responses->isEmpty())
  <p class="text-muted">Belum ada balasan.</p>
  @else
  <div class="table-responsive">
    <table class="table table-bordered">
      <tbody>
        @foreach ($ticket->responses as $response)
        <tr>
          <td><strong>{{ $response->user->name }}</strong></td>
          <td>{{ $response->message }}</td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
  @endif
</div>

@if($ticket->status !== 'selesai')
  @if(auth()->user()->role == 'admin' || auth()->id() == $ticket->user_id)
  <div class="mt-4">
    <h3>Kirim Balasan</h3>
    <form method="POST" action="{{ route('responses.store', $ticket) }}">
      @csrf
      <div class="mb-3">
        <label for="message" class="form-label">Pesan:</label>
        <textarea id="message" name="message" class="form-control" required></textarea>
      </div>
      <button type="submit" class="btn btn-primary">Kirim Balasan</button>
    </form>
  </div>
  @endif
@else
<p class="text-danger"><strong>Tiket ini telah ditutup. Anda tidak dapat mengirim balasan.</strong></p>
@endif

@endsection