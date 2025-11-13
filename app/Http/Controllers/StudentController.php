<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::latest()->paginate(10);
        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
{
    $request->validate([
        'nama' => 'required',
        'nim' => 'required',
        'semester' => 'required',
        'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $student = new Student();
    $student->nama = $request->nama;
    $student->nim = $request->nim;
    $student->semester = $request->semester;

    if ($request->hasFile('foto')) {
        // Simpan file ke storage/app/public/photos
        $path = $request->file('foto')->store('photos', 'public');
        $student->foto = $path;
    }

    $student->save();

    return redirect()->route('students.index')->with('success', 'Data mahasiswa berhasil ditambahkan.');
}



    public function show(Student $student)
    {
        return view('students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'nim' => ['required','string','max:50', Rule::unique('students','nim')->ignore($student->id)],
            'semester' => 'required|string|max:50',
            'foto' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            // hapus file lama (jika ada)
            if ($student->foto) {
                $oldPath = str_replace('/storage/', 'public/', $student->foto);
                Storage::delete($oldPath);
            }
            $path = $request->file('foto')->store('public/fotos');
            $data['foto'] = Storage::url($path);
        }

        $student->update($data);

        return redirect()->route('students.index')->with('success', 'Data mahasiswa berhasil diupdate.');
    }

    public function destroy(Student $student)
    {
        if ($student->foto) {
            $oldPath = str_replace('/storage/', 'public/', $student->foto);
            Storage::delete($oldPath);
        }
        $student->delete();
        return redirect()->route('students.index')->with('success', 'Data mahasiswa berhasil dihapus.');
    }
}
