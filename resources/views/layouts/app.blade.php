<!DOCTYPE html>
<html>
<head>
  <title>SupportDesk</title>
</head>
<body>
  <h2>SupportDesk | {{ ($title) }}</h2>
  <hr>
  <nav style="display: flex; align-items: center; gap: 10px;">
    <a href="{{ route('tickets.index') }}">Home</a> | 
    <a href="{{ route('tickets.create') }}">Buat Tiket Baru</a> | 
    <p style="margin: 0;">Hai, {{ auth()->user()->name }}</p>
    <form method="POST" action="{{ route('logout') }}">
      @csrf
      <button type="submit">Logout</button>
    </form>
  </nav>
  <hr>
  @yield('content')
</body>
</html>