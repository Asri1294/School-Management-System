<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TeacherController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search'));

        $query = Teacher::leftJoin('tbl_users', 'tbl_teachers.user_id', '=', 'tbl_users.id')
            ->where('tbl_teachers.archived', 0)
            ->select('tbl_teachers.*', 'tbl_users.email')
            ->with(['subjects' => fn ($query) => $query->where('tbl_subjects.archived', 0)]);

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('tbl_teachers.full_name', 'like', "%{$search}%")
                    ->orWhere('tbl_teachers.nip', 'like', "%{$search}%");
            });
        }

        $direction = $request->query('sort') === 'za' ? 'desc' : 'asc';
        $teachers = $query->orderBy('tbl_teachers.full_name', $direction)->get();

        return view('teachers.index', compact('teachers'));
    }

    public function export(Request $request)
    {
        $teachers = $this->index($request)->getData()['teachers'];

        return response()->streamDownload(function () use ($teachers) {
            $file = fopen('php://output', 'w');
            fwrite($file, "\xEF\xBB\xBF");
            fputcsv($file, ['NIP', 'Nama Lengkap', 'Email', 'Telepon', 'Mata Pelajaran'], ',');

            foreach ($teachers as $teacher) {
                // "\t" membuat Excel membaca angka panjang sebagai teks
                fputcsv($file, [
                    $teacher->nip ? "\t" . $teacher->nip : '',
                    ltrim($teacher->full_name, '=+-@'),
                    $teacher->email,
                    $teacher->phone ? "\t" . $teacher->phone : '',
                    $teacher->subjects->pluck('code')->implode(', '),
                ], ',');
            }

            fclose($file);
        }, 'data-guru-' . now('Asia/Makassar')->format('Ymd-His') . '.csv');
    }

    public function create()
    {
        $subjects = Subject::where('archived', 0)->orderBy('code')->get();

        return view('teachers.add', compact('subjects'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:100'],
            'nip' => ['nullable', 'string', 'max:20', 'unique:tbl_teachers,nip'],
            'phone' => ['nullable', 'string', 'max:20'],
            'email' => ['required', 'email', 'max:100', 'unique:tbl_users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'subjects' => ['nullable', 'array'],
            'subjects.*' => [Rule::exists('tbl_subjects', 'id')->where('archived', 0)],
        ], [
            'full_name.required' => 'Nama lengkap wajib diisi.',
            'nip.unique' => 'NIP sudah dipakai.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak benar.',
            'email.unique' => 'Email sudah dipakai.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Ulangan kata sandi tidak sama.',
        ]);

        DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['full_name'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'role' => 'teacher',
            ]);

            $teacher = Teacher::create([
                'user_id' => $user->id,
                'nip' => $validated['nip'] ?? null,
                'full_name' => $validated['full_name'],
                'phone' => $validated['phone'] ?? null,
            ]);

            $teacher->subjects()->sync($validated['subjects'] ?? []);
        });

        return redirect()->route('teachers.index')->with('success', 'Guru berhasil ditambahkan.');
    }

    public function edit(Teacher $teacher)
    {
        $subjects = Subject::where('archived', 0)->orderBy('code')->get();

        return view('teachers.edit', compact('teacher', 'subjects'));
    }

    public function update(Request $request, Teacher $teacher)
    {
        $rules = [
            'full_name' => ['required', 'string', 'max:100'],
            'nip' => ['nullable', 'string', 'max:20', Rule::unique('tbl_teachers', 'nip')->ignore($teacher->id)],
            'phone' => ['nullable', 'string', 'max:20'],
            'subjects' => ['nullable', 'array'],
            'subjects.*' => [Rule::exists('tbl_subjects', 'id')->where('archived', 0)],
        ];

        if ($teacher->user) {
            $rules['email'] = ['required', 'email', 'max:100', Rule::unique('tbl_users', 'email')->ignore($teacher->user_id)];
        }

        $validated = $request->validate($rules, [
            'full_name.required' => 'Nama lengkap wajib diisi.',
            'nip.unique' => 'NIP sudah dipakai.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak benar.',
            'email.unique' => 'Email sudah dipakai.',
        ]);

        DB::transaction(function () use ($validated, $teacher) {
            $teacher->update([
                'nip' => $validated['nip'] ?? null,
                'full_name' => $validated['full_name'],
                'phone' => $validated['phone'] ?? null,
            ]);

            if ($teacher->user) {
                $teacher->user->update(['email' => $validated['email']]);
            }

            $teacher->subjects()->sync($validated['subjects'] ?? []);
        });

        return redirect()->route('teachers.index')->with('success', 'Data guru berhasil diubah.');
    }

    public function destroy(Teacher $teacher)
    {
        DB::transaction(function () use ($teacher) {
            $teacher->update(['archived' => 1]);
            $teacher->user?->update(['archived' => 1]);
        });

        return redirect()->route('teachers.index')->with('success', 'Data guru berhasil dihapus.');
    }
}
