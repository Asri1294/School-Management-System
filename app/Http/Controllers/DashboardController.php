<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;

class DashboardController extends Controller
{
    public function index()
    {
        $summary = null;
        $studentsPerClass = collect();
        $teachersPerSubject = collect();

        if (in_array(auth()->user()->role, ['admin', 'teacher'])) {
            $summary = [
                'students' => Student::where('archived', 0)->count(),
                'teachers' => Teacher::where('archived', 0)->count(),
                'classes' => SchoolClass::where('archived', 0)->count(),
                'subjects' => Subject::where('archived', 0)->count(),
            ];

                $studentsPerClass = SchoolClass::leftJoin('tbl_students', function ($join) {
                $join->on('tbl_students.class_id', '=', 'tbl_classes.id')
                    ->where('tbl_students.archived', 0);
            })
                ->where('tbl_classes.archived', 0)
                ->groupBy('tbl_classes.id', 'tbl_classes.name')
                ->orderBy('tbl_classes.name')
                ->select('tbl_classes.id', 'tbl_classes.name')
                ->selectRaw('COUNT(tbl_students.id) as total')
                ->get();

            // Hitung guru aktif untuk tiap mapel aktif
            $teachersPerSubject = Subject::where('archived', 0)
                ->withCount(['teachers' => function ($query) {
                    $query->where('tbl_teachers.archived', 0);
                }])
                ->orderBy('name')
                ->get();
        }

        $student = null;
        $schedulesByDay = collect();
        $semester = null;

        if (auth()->user()->role === 'student') {
            $student = Student::join('tbl_classes', 'tbl_students.class_id', '=', 'tbl_classes.id')
                ->where('tbl_students.user_id', auth()->id())
                ->where('tbl_students.archived', 0)
                ->select('tbl_students.*', 'tbl_classes.name as class_name', 'tbl_classes.academic_year')
                ->first();

            if ($student) {
                // Ambil semester terbaru yang sudah punya jadwal
                $semester = Schedule::where('class_id', $student->class_id)
                    ->where('archived', 0)
                    ->max('semester');

                $schedulesByDay = Schedule::with('subject')
                    ->where('class_id', $student->class_id)
                    ->where('semester', $semester)
                    ->where('archived', 0)
                    ->orderBy('day')
                    ->orderBy('start_time')
                    ->get()
                    ->groupBy('day');
            }
        }

        return view('dashboard.index', compact('summary', 'student', 'studentsPerClass', 'teachersPerSubject', 'schedulesByDay', 'semester'));
    }
}