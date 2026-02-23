@extends('layouts.app')

@section('content')
<div class="card">
  <div class="card-header bg-primary text-white">
    <h5 class="card-title">{{ $title }}</h5>
  </div>
  
  <div class="card-body">
    <form method="POST" action="{{ route('tickets.store') }}">
      @csrf
      <div class="mb-3">
        <label for="title" class="form-label">Judul Tiket</label>
        <input type="text" class="form-control" id="title" name="title" required />
      </div>
      <div class="mb-3">
        <label for="description" class="form-label">Deskripsi</label>
        <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
      </div>
      <div class="card-footer">
        <button type="submit" class="btn btn-primary">Submit</button>
      </div>
    </form>
  </div>
</div>

@endsection