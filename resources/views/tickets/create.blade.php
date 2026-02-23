@extends('layouts.app')

@section('content')
<form method="POST" action="{{ route('tickets.store') }}" enctype="multipart/form-data">
  @csrf
  <table cellpadding="5">
    <tr>
      <td>Judul</td>
      <td><input type="text" name="title" required></td>
    </tr>
    <tr>
      <td>Deskripsi</td>
      <td><textarea name="description" required></textarea></td>
    </tr>

    <tr>
      <td>Foto (Opsional)</td>
      <td><input type="file" name="photo" accept="image/*"></td>
    </tr>

    <tr>
      <td><button type="submit">Kirim</button></td>
    </tr>
  </table>
</form>
@endsection