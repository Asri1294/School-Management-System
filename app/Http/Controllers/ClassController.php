<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ClassController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search'));
        $year = $request->query('year');

        $query = SchoolClass::leftJoin('tbl_students', function ($join) {
                $join->on('tbl_classes.id', '=', 'tbl_students.class_id')
                    ->where('tbl_students.archived', 0);
            })
            ->where('tbl_classes.archived', 0)
            ->select('tbl_classes.*', DB::raw('COUNT(tbl_students.id) as student_count'))
            ->groupBy(
                'tbl_classes.id',
                'tbl_classes.name',
                'tbl_classes.academic_year',
                'tbl_classes.archived',
                'tbl_classes.created_at',
                'tbl_classes.updated_at'
            );

        if ($search !== '') {
            $query->where('tbl_classes.name', 'like', "%{$search}%");
        }

        if ($year) {
            $query->where('tbl_classes.academic_year', $year);
        }

        $classes = $query->orderBy('tbl_classes.name')->get();
        $academicYears = SchoolClass::where('archived', 0)
            ->distinct()
            ->orderByDesc('academic_year')
            ->pluck('academic_year');

        return view('classes.index', compact('classes', 'academicYears'));
    }

    public function create()
    {
        return view('classes.add');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => [
                'required', 'string', 'max:50',
                Rule::unique('tbl_classes', 'name')->where('academic_year', $request->academic_year),
            ],
            'academic_year' => ['required', 'regex:/^\d{4}\/\d{4}$/'],
        ], [
            'name.required' => 'Nama kelas wajib diisi.',
            'name.max' => 'Nama kelas maksimal 50 karakter.',
            'name.unique' => 'Kelas ini sudah ada untuk tahun ajaran tersebut.',
            'academic_year.required' => 'Tahun ajaran wajib diisi.',
            'academic_year.regex' => 'Format tahun ajaran harus seperti 2026/2027.',
        ]);

        SchoolClass::create($validated);

        return redirect()->route('classes.index')
            ->with('success', 'Data kelas berhasil ditambahkan.');
    }

    public function edit(SchoolClass $schoolClass)
    {
        return view('classes.edit', compact('schoolClass'));
    }

    public function update(Request $request, SchoolClass $schoolClass)
    {
        $validated = $request->validate([
            'name' => [
                'required', 'string', 'max:50',
                Rule::unique('tbl_classes', 'name')
                    ->where('academic_year', $request->academic_year)
                    ->ignore($schoolClass->id),
            ],
            'academic_year' => ['required', 'regex:/^\d{4}\/\d{4}$/'],
        ], [
            'name.required' => 'Nama kelas wajib diisi.',
            'name.max' => 'Nama kelas maksimal 50 karakter.',
            'name.unique' => 'Kelas ini sudah ada untuk tahun ajaran tersebut.',
            'academic_year.required' => 'Tahun ajaran wajib diisi.',
            'academic_year.regex' => 'Format tahun ajaran harus seperti 2026/2027.',
        ]);

        $schoolClass->update($validated);

        return redirect()->route('classes.index')
            ->with('success', 'Data kelas berhasil diperbarui.');
    }

    public function destroy(SchoolClass $schoolClass)
    {
        $studentCount = Student::where('class_id', $schoolClass->id)
            ->where('archived', 0)
            ->count();

        if ($studentCount > 0) {
            return redirect()->route('classes.index')
                ->with('error', "Kelas tidak bisa dihapus karena masih memiliki {$studentCount} siswa.");
        }

        $scheduleCount = Schedule::where('class_id', $schoolClass->id)
            ->where('archived', 0)
            ->count();

        if ($scheduleCount > 0) {
            return redirect()->route('classes.index')
                ->with('error', "Kelas tidak bisa dihapus karena masih memiliki {$scheduleCount} jadwal.");
        }

        $schoolClass->update(['archived' => true]);

        return redirect()->route('classes.index')
            ->with('success', 'Data kelas berhasil dihapus.');
    }
}
