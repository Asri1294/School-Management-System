<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search'));
        $classFilter = $request->query('class');
        $status = $request->query('status');
        $sort = $request->query('sort');

        $query = Student::join('tbl_classes', 'tbl_students.class_id', '=', 'tbl_classes.id')
            ->where('tbl_students.archived', 0)
            ->select('tbl_students.*', 'tbl_classes.name as class_name');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('tbl_students.full_name', 'like', "%{$search}%")
                    ->orWhere('tbl_students.nis', 'like', "%{$search}%");
            });
        }

        if ($classFilter) {
            $query->where('tbl_students.class_id', $classFilter);
        }

        if ($status) {
            $query->where('tbl_students.status', $status);
        }

        match ($sort) {
            'az' => $query->orderBy('tbl_students.full_name'),
            'za' => $query->orderByDesc('tbl_students.full_name'),
            'newest' => $query->orderByDesc('tbl_students.id'),
            'oldest' => $query->orderBy('tbl_students.id'),
            'class_desc' => $query->orderByDesc('tbl_classes.name')->orderBy('tbl_students.full_name'),
            default => $query->orderBy('tbl_classes.name')->orderBy('tbl_students.full_name'),
        };

        $students = $query->get();
        $classes = SchoolClass::where('archived', 0)->orderBy('name')->get();

        return view('students.index', compact('students', 'classes'));
    }

    public function export(Request $request)
    {
        // Pakai daftar yang sama dengan halaman (ikut cari, filter, urutan)
        $students = $this->index($request)->getData()['students'];

        return response()->streamDownload(function () use ($students) {
            $file = fopen('php://output', 'w');
            fwrite($file, "\xEF\xBB\xBF"); // tanda UTF-8 agar Excel membaca huruf dengan benar
            fputcsv($file, ['NIS', 'Nama Lengkap', 'Kelas', 'Tanggal Lahir', 'Status'], ',');

            foreach ($students as $student) {
                fputcsv($file, [
                    $student->nis,
                    ltrim($student->full_name, '=+-@'), // cegah dianggap rumus
                    $student->class_name,
                    $student->date_of_birth?->format('Y-m-d'),
                    $student->status === 'active' ? 'Aktif' : 'Pindah',
                ], ',');
            }

            fclose($file);
        }, 'data-siswa-' . now('Asia/Makassar')->format('Ymd-His') . '.csv');
    }

    public function create()
    {
        $classes = SchoolClass::where('archived', 0)
            ->orderBy('name')
            ->get();

        return view('students.add', compact('classes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nis' => ['required', 'digits:4', 'unique:tbl_students,nis'],
            'full_name' => ['required', 'string', 'max:100'],
            'class_id' => ['required', 'exists:tbl_classes,id'],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
        ], [
            'nis.required' => 'NIS wajib diisi.',
            'nis.digits' => 'NIS harus terdiri dari 4 angka.',
            'nis.unique' => 'NIS ini sudah dipakai siswa lain.',
            'full_name.required' => 'Nama lengkap wajib diisi.',
            'full_name.max' => 'Nama lengkap maksimal 100 karakter.',
            'class_id.required' => 'Kelas wajib dipilih.',
            'class_id.exists' => 'Kelas yang dipilih tidak valid.',
            'date_of_birth.date' => 'Tanggal lahir tidak valid.',
            'date_of_birth.before' => 'Tanggal lahir harus sebelum hari ini.',
        ]);

        Student::create($validated);

        return redirect()->route('students.index')
            ->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function edit(Student $student)
    {
        $classes = SchoolClass::where('archived', 0)
            ->orderBy('name')
            ->get();

        return view('students.edit', compact('student', 'classes'));
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'nis' => ['required', 'digits:4', Rule::unique('tbl_students', 'nis')->ignore($student->id)],
            'full_name' => ['required', 'string', 'max:100'],
            'class_id' => ['required', 'exists:tbl_classes,id'],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'status' => ['required', Rule::in(['active', 'transferred'])],
        ], [
            'nis.required' => 'NIS wajib diisi.',
            'nis.digits' => 'NIS harus terdiri dari 4 angka.',
            'nis.unique' => 'NIS ini sudah dipakai siswa lain.',
            'full_name.required' => 'Nama lengkap wajib diisi.',
            'full_name.max' => 'Nama lengkap maksimal 100 karakter.',
            'class_id.required' => 'Kelas wajib dipilih.',
            'class_id.exists' => 'Kelas yang dipilih tidak valid.',
            'date_of_birth.date' => 'Tanggal lahir tidak valid.',
            'date_of_birth.before' => 'Tanggal lahir harus sebelum hari ini.',
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status yang dipilih tidak valid.',
        ]);

        $student->update($validated);

        return redirect()->route('students.index')
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Student $student)
    {
        $student->update(['archived' => true]);

        if ($student->user_id) {
            User::where('id', $student->user_id)->update(['archived' => true]);
        }

        return redirect()->route('students.index')
            ->with('success', 'Data siswa berhasil dihapus.');
    }
}
