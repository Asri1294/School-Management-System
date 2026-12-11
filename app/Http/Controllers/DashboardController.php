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

        return view('dashboard.index', compact('summary'));
    }
}
