@extends('layout.master')

@section('content')

<h1>Edit Mahasiswa</h1>

<form action="/update/{{ $mahasiswa->id }}" method="POST">
    @csrf
    @method('PUT')

    <p>Nama:</p>
    <input type="text" name="nama" value="{{ $mahasiswa->nama }}">

    <p>Jurusan:</p>
    <input type="text" name="jurusan" value="{{ $mahasiswa->jurusan }}">

    <br><br>
    <button type="submit">Update</button>
</form>

@endsection