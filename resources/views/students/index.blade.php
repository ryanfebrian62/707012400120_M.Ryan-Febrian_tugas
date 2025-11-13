@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
  <h4>Daftar Mahasiswa</h4>
  <a href="{{ route('students.create') }}" class="btn btn-success">Tambah Mahasiswa</a>
</div>

<table class="table table-bordered align-middle">
  <thead>
    <tr>
      <th>#</th>
      <th>Foto</th>
      <th>Nama</th>
      <th>NIM</th>
      <th>Semester</th>
      <th>Action</th>
    </tr>
  </thead>
  <tbody>
    @forelse($students as $student)
      <tr>
        <td>{{ $loop->iteration + ($students->currentPage()-1)*$students->perPage() }}</td>
        <td>
           @if($student->foto)
    <img src="{{ asset('storage/' . $student->foto) }}" 
         alt="Foto {{ $student->nama }}" 
         width="60" height="60" 
         class="rounded"
         style="object-fit: cover;">
          @else
              <span class="text-muted">Tidak ada foto</span>
          @endif
        </td>
        <td>{{ $student->nama }}</td>
        <td>{{ $student->nim }}</td>
        <td>{{ $student->semester }}</td>
        <td style="width:180px;">
          <a href="{{ route('students.show', $student) }}" class="btn btn-sm btn-info">Lihat</a>
          <a href="{{ route('students.edit', $student) }}" class="btn btn-sm btn-warning">Edit</a>

          <form action="{{ route('students.destroy', $student) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data?')">
            @csrf
            @method('DELETE')
            <button class="btn btn-sm btn-danger">Hapus</button>
          </form>
        </td>
      </tr>
    @empty
      <tr>
        <td colspan="6" class="text-center">Belum ada data</td>
      </tr>
    @endforelse
  </tbody>
</table>

<div class="d-flex justify-content-center">
  {{ $students->links() }}
</div>
@endsection
