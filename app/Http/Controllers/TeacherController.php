<?php

namespace App\Http\Controllers;

use App\Models\Teacher;

class TeacherController extends Controller
{
    public function index()
    {
        $teachers = Teacher::leftJoin('tbl_users', 'tbl_teachers.user_id', '=', 'tbl_users.id')
            ->where('tbl_teachers.archived', 0)
            ->select('tbl_teachers.*', 'tbl_users.email')
            ->with(['subjects' => fn ($query) => $query->where('tbl_subjects.archived', 0)])
            ->orderBy('tbl_teachers.full_name')
            ->get();

        return view('teachers.index', compact('teachers'));
    }
}
