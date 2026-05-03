@extends('layout.master')

@section('content')

<h1>Form Mahasiswa</h1>

<form action="/simpan" method="POST">
    @csrf

    <p>Nama:</p>
    <input type="text" name="nama">

    <p>Jurusan:</p>
    <input type="text" name="jurusan">

    <br><br>
    <button type="submit">Kirim</button>
</form>

@endsection