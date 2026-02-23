@extends('layouts.app')

@section('content')
<div class="card">
  <div class="card-header bg-primary text-white">
    <h5 class="card-title">{{ $title }}</h5>
  </div>
  <div class="card-body">
    <table class="table table-bordered table-striped">
      <thead class="thead-dark">
        <tr>
          <th>#</th>
          <th>Nama Tiket</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($tickets as $ticket)
        <tr>
          <td>{{ $loop->index+1 }}</td>
          <td>
            <a href="{{ route('tickets.show', $ticket->id) }}">
            {{ $ticket->title }}</a>
          </td>
          <td>
            @if(auth()->user()->role == 'admin')
            <form method="POST" action="{{ route('tickets.updateStatus', $ticket) }}">
              @csrf
              <select class="form-select" name="status" onchange="this.form.submit()">
                <option value="menunggu" {{ $ticket->status == 'menunggu'
                  ? 'selected' : '' }}>Menunggu</option>
                <option value="diproses" {{ $ticket->status == 'diproses'
                  ? 'selected' : '' }}>Diproses</option>
                <option value="selesai" {{ $ticket->status == 'selesai'
                  ? 'selected' : '' }}>Selesai</option>
              </select>
            </form>
            @else
              {{ $ticket->status }}
            @endif
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>    
  </div>
</div>

@endsection