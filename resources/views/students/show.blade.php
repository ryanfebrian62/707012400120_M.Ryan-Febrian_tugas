@extends('layouts.app')

@section('content')
<h4>Detail Mahasiswa</h4>

<div class="card" style="max-width:600px;">
  <div class="card-body">
    @if($student->foto)
      <img src="{{ $student->foto }}" class="img-fluid mb-3" style="max-height:200px;">
    @endif

    <p><strong>Nama:</strong> {{ $student->nama }}</p>
    <p><strong>NIM:</strong> {{ $student->nim }}</p>
    <p><strong>Semester:</strong> {{ $student->semester }}</p>
    <p><strong>Created:</strong> {{ $student->created_at->format('d-m-Y H:i') }}</p>
  </div>
</div>

<a href="{{ route('students.index') }}" class="btn btn-secondary mt-3">Kembali</a>
@endsection
