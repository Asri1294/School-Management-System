<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;

class DashboardController extends Controller
{
    public function index()
    {
    $summary = null;

        if (in_array(auth()->user()->role, ['admin', 'teacher'])) {
            $summary = [
                'students' => Student::where('archived', 0)->count(),
                'teachers' => Teacher::where('archived', 0)->count(),
                'classes' => SchoolClass::where('archived', 0)->count(),
                'subjects' => Subject::where('archived', 0)->count(),
            ];
        }

                $student = null;

        if (auth()->user()->role === 'student') {
            $student = Student::join('tbl_classes', 'tbl_students.class_id', '=', 'tbl_classes.id')
                ->where('tbl_students.user_id', auth()->id())
                ->where('tbl_students.archived', 0)
                ->select('tbl_students.*', 'tbl_classes.name as class_name', 'tbl_classes.academic_year')
                ->first();
        }

        return view('dashboard.index', compact('summary', 'student'));
    }
}
