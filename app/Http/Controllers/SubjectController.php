<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SubjectController extends Controller
{
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('cari'));

        $query = Subject::where('archived', 0)
            ->with(['teachers' => function ($query) {
                $query->where('tbl_teachers.archived', 0)
                    ->orderBy('tbl_teachers.full_name');
            }]);

        if ($cari !== '') {
            $query->where(function ($q) use ($cari) {
                $q->where('code', 'like', "%{$cari}%")
                    ->orWhere('name', 'like', "%{$cari}%");
            });
        }

        match ($request->query('urut')) {
            'za' => $query->orderByDesc('name'),
            'kode' => $query->orderBy('code'),
            default => $query->orderBy('name'),
        };

        $subjects = $query->get();

        return view('subjects.index', compact('subjects'));
    }

    public function create()
    {
        return view('subjects.add');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', 'unique:tbl_subjects,code'],
            'name' => ['required', 'string', 'max:100'],
        ], [
            'code.required' => 'Kode wajib diisi.',
            'code.max' => 'Kode maksimal 20 karakter.',
            'code.unique' => 'Kode ini sudah dipakai mata pelajaran lain.',
            'name.required' => 'Nama mata pelajaran wajib diisi.',
            'name.max' => 'Nama mata pelajaran maksimal 100 karakter.',
        ]);

        $validated['code'] = strtoupper($validated['code']);

        Subject::create($validated);

        return redirect()->route('subjects.index')
            ->with('success', 'Data mata pelajaran berhasil ditambahkan.');
    }

    public function edit(Subject $subject)
    {
        return view('subjects.edit', compact('subject'));
    }

    public function update(Request $request, Subject $subject)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', Rule::unique('tbl_subjects', 'code')->ignore($subject->id)],
            'name' => ['required', 'string', 'max:100'],
        ], [
            'code.required' => 'Kode wajib diisi.',
            'code.max' => 'Kode maksimal 20 karakter.',
            'code.unique' => 'Kode ini sudah dipakai mata pelajaran lain.',
            'name.required' => 'Nama mata pelajaran wajib diisi.',
            'name.max' => 'Nama mata pelajaran maksimal 100 karakter.',
        ]);

        $validated['code'] = strtoupper($validated['code']);

        $subject->update($validated);

        return redirect()->route('subjects.index')
            ->with('success', 'Data mata pelajaran berhasil diperbarui.');
    }

    public function destroy(Subject $subject)
    {
        $jumlahGuru = $subject->teachers()
            ->where('tbl_teachers.archived', 0)
            ->count();

        if ($jumlahGuru > 0) {
            return redirect()->route('subjects.index')
                ->with('error', "Mata pelajaran tidak bisa dihapus karena masih dipakai {$jumlahGuru} guru.");
        }

        $jumlahJadwal = Schedule::where('subject_id', $subject->id)
            ->where('archived', 0)
            ->count();

        if ($jumlahJadwal > 0) {
            return redirect()->route('subjects.index')
                ->with('error', "Mata pelajaran tidak bisa dihapus karena masih ada di {$jumlahJadwal} jadwal.");
        }
        
        $subject->update(['archived' => true]);

        return redirect()->route('subjects.index')
            ->with('success', 'Data mata pelajaran berhasil dihapus.');
    }
}
