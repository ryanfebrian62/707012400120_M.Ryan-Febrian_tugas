@extends('layouts.app')

@section('content')
<h4>Tambah Mahasiswa</h4>

<form action="{{ route('students.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="form-group">
        <label for="nama">Nama</label>
        <input type="text" name="nama" class="form-control" required>
    </div>

    <div class="form-group">
        <label for="nim">NIM</label>
        <input type="text" name="nim" class="form-control" required>
    </div>

    <div class="form-group">
        <label for="semester">Semester</label>
        <input type="number" name="semester" class="form-control" required>
    </div>

    <div class="form-group">
        <label for="foto">Foto</label>
        <input type="file" name="foto" class="form-control">
    </div>

    <button type="submit" class="btn btn-success mt-3">Simpan</button>
</form>

@endsection
