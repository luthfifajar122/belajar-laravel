@extends('layout.master')

@section('content')

<h1 class="mb-4">Form Mahasiswa</h1>

@if ($errors->any())

    <div class="alert alert-danger">

        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>

    </div>

@endif
<form action="/simpan" method="POST">
    @csrf

    <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="nama" class="form-control">
    </div>

    <div class="mb-3">
        <label>Jurusan</label>
        <input type="text" name="jurusan" class="form-control">
    </div>

    <button type="submit" class="btn btn-primary">
        Kirim
    </button>
</form>

<hr>

<h2>Data Mahasiswa</h2>

<form action="/" method="GET" class="mb-3">

    <input type="text"
           name="search"
           class="form-control"
           placeholder="Cari nama mahasiswa">

</form>

<table class="table table-bordered table-striped mt-4">
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Jurusan</th>
        <th>Aksi</th>
    </tr>

    @foreach($mahasiswa as $data)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $data->nama }}</td>
        <td>{{ $data->jurusan }}</td>

        <td>
            <a href="/edit/{{ $data->id }}"
               class="btn btn-warning btn-sm">
               Edit
            </a>

            <form action="/delete/{{ $data->id }}"
                  method="POST"
                  style="display:inline;">

                @csrf
                @method('DELETE')

                <button type="submit"
                        class="btn btn-danger btn-sm">
                        Delete
                </button>
            </form>
        </td>

    </tr>
    @endforeach

</table>

@endsection