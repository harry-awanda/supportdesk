@extends('auth.app')

@section('content')
<form method="POST" action="{{ route('postLogin') }}">
  @csrf
  <table cellpadding="5">
    <tr>
      <td>Username</td>
      <td><input type="text" name="username"></td>
    </tr>
    <tr>
      <td>Password</td>
      <td><input type="password" name="password"></td>
    </tr>
    <tr>
      <td>
        <p>Belum punya akun?
          <a href="{{ route('register') }}">Daftar</a>
        </p>
      </td>
      <td align="center">
        <button type="submit">Masuk</button>
      </td>
    </tr>
  </table>
</form>
@endsection