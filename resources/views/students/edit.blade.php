@extends('layouts.app')

@section('content')
<h4>Edit Mahasiswa</h4>

<form action="{{ route('students.update', $student) }}" method="POST" enctype="multipart/form-data">
  @csrf
  @method('PUT')

  <div class="mb-3">
    <label class="form-label">Nama</label>
    <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama', $student->nama) }}">
    @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
  </div>

  <div class="mb-3">
    <label class="form-label">NIM</label>
    <input type="text" name="nim" class="form-control @error('nim') is-invalid @enderror" value="{{ old('nim', $student->nim) }}">
    @error('nim') <div class="invalid-feedback">{{ $message }}</div> @enderror
  </div>

  <div class="mb-3">
    <label class="form-label">Semester</label>
    <input type="text" name="semester" class="form-control @error('semester') is-invalid @enderror" value="{{ old('semester', $student->semester) }}">
    @error('semester') <div class="invalid-feedback">{{ $message }}</div> @enderror
  </div>

  <div class="mb-3">
    <label class="form-label">Foto (ganti jika ingin)</label>
    <input type="file" name="foto" class="form-control @error('foto') is-invalid @enderror">
    @error('foto') <div class="invalid-feedback">{{ $message }}</div> @enderror

    @if($student->foto)
      <div class="mt-2">
        <img src="{{ $student->foto }}" alt="" style="max-height:120px;">
      </div>
    @endif
  </div>

  <button class="btn btn-primary">Update</button>
  <a href="{{ route('students.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection
