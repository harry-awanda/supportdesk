@extends('auth.app')

@section('content')
<form method="POST" action="{{ route('postLogin') }}">
  @csrf
  <div class="mb-3">
    <label for="username" class="form-label">Username</label>
    <input type="text" class="form-control @error('username') is-invalid @enderror" id="username" name="username" value="{{ old('username') }}">
    @error('username')
      <div class="invalid-feedback">{{ $message }}</div>
    @enderror
  </div>

  <div class="mb-3">
    <label for="password" class="form-label">Password</label>
    <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password">
    @error('password')
      <div class="invalid-feedback">{{ $message }}</div>
    @enderror
  </div>

  <p>Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>

  <button type="submit" class="btn btn-primary w-100">Masuk</button>
</form>
@endsection