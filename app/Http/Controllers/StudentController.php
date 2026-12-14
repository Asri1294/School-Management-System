<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::join('tbl_classes', 'tbl_students.class_id', '=', 'tbl_classes.id')
            ->where('tbl_students.archived', 0)
            ->select('tbl_students.*', 'tbl_classes.name as class_name')
            ->orderBy('tbl_classes.name')
            ->orderBy('tbl_students.full_name')
            ->get();

        return view('students.index', compact('students'));
    }
}
