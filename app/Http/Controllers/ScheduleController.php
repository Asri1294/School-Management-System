<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\SchoolClass;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ScheduleController extends Controller
{
    private array $dayNames = [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu'];

    public function index(Request $request)
    {
        $classes = SchoolClass::where('archived', 0)->orderBy('name')->get();
        $classId = (int) $request->query('class', $classes->first()?->id);
        $latestSemester = Schedule::where('archived', 0)->max('semester') ?? 1;
        $semester = (int) $request->query('semester', $latestSemester);

        $schedules = Schedule::with('subject')
            ->where('archived', 0)
            ->where('class_id', $classId)
            ->where('semester', $semester)
            ->orderBy('day')
            ->orderBy('start_time')
            ->get();

        $dayNames = $this->dayNames;

        return view('schedules.index', compact('classes', 'classId', 'semester', 'schedules', 'dayNames'));
    }

    public function create(Request $request)
    {
        $schedule = new Schedule([
            'class_id' => $request->query('class'),
            'semester' => $request->query('semester', 1),
        ]);

        return view('schedules.add', $this->formData($schedule));
    }

    public function store(Request $request)
    {
        $schedule = Schedule::create($this->validateSchedule($request));

        return $this->redirectToIndex($schedule, 'Jadwal berhasil ditambahkan.');
    }

    public function edit(Schedule $schedule)
    {
        abort_if($schedule->archived, 404);

        return view('schedules.edit', $this->formData($schedule));
    }

    public function update(Request $request, Schedule $schedule)
    {
        abort_if($schedule->archived, 404);

        $schedule->update($this->validateSchedule($request, $schedule->id));

        return $this->redirectToIndex($schedule, 'Jadwal berhasil diperbarui.');
    }

    public function destroy(Schedule $schedule)
    {
        $schedule->update(['archived' => true]);

        return $this->redirectToIndex($schedule, 'Jadwal berhasil dihapus.');
    }

    private function formData(Schedule $schedule): array
    {
        return [
            'schedule' => $schedule,
            'classes' => SchoolClass::where('archived', 0)->orderBy('name')->get(),
            'subjects' => Subject::where('archived', 0)->orderBy('name')->get(),
            'dayNames' => $this->dayNames,
            'activities' => Schedule::where('archived', 0)->whereNotNull('activity')
                ->distinct()->orderBy('activity')->pluck('activity'),
        ];
    }

    private function redirectToIndex(Schedule $schedule, string $message)
    {
        return redirect()->route('schedules.index', [
            'class' => $schedule->class_id,
            'semester' => $schedule->semester,
        ])->with('success', $message);
    }

    private function validateSchedule(Request $request, ?int $ignoreId = null): array
    {
        $request->merge([
            'start_time' => str_replace('.', ':', (string) $request->input('start_time')),
            'end_time' => str_replace('.', ':', (string) $request->input('end_time')),
        ]);

        $data = $request->validate([
            'class_id' => ['required', Rule::exists('tbl_classes', 'id')->where('archived', 0)],
            'semester' => ['required', 'in:1,2'],
            'day' => ['required', 'integer', 'between:1,6'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'subject_id' => ['nullable', 'required_without:activity', Rule::exists('tbl_subjects', 'id')->where('archived', 0)],
            'activity' => ['nullable', 'string', 'max:50'],
        ], [
            'class_id.required' => 'Kelas wajib dipilih.',
            'semester.required' => 'Semester wajib dipilih.',
            'day.required' => 'Hari wajib dipilih.',
            'start_time.required' => 'Jam mulai wajib diisi.',
            'start_time.date_format' => 'Tulis jam seperti 07.30.',
            'end_time.required' => 'Jam selesai wajib diisi.',
            'end_time.date_format' => 'Tulis jam seperti 08.05.',
            'end_time.after' => 'Jam selesai harus sesudah jam mulai.',
            'subject_id.required_without' => 'Pilih mata pelajaran atau isi kegiatan.',
            'activity.max' => 'Kegiatan maksimal 50 karakter.',
        ]);

        if (!empty($data['subject_id']) && !empty($data['activity'])) {
            throw ValidationException::withMessages([
                'activity' => 'Isi salah satu saja: mata pelajaran atau kegiatan.',
            ]);
        }

        $hasConflict = Schedule::where('archived', 0)
            ->where('class_id', $data['class_id'])
            ->where('semester', $data['semester'])
            ->where('day', $data['day'])
            ->where('start_time', '<', $data['end_time'])
            ->where('end_time', '>', $data['start_time'])
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists();

        if ($hasConflict) {
            throw ValidationException::withMessages([
                'start_time' => 'Jam ini bentrok dengan jadwal lain di kelas dan hari yang sama.',
            ]);
        }

        if (!empty($data['subject_id'])) {
            $subject = Subject::find($data['subject_id']);
            $schoolClass = SchoolClass::find($data['class_id']);

            if ($subject->code === 'BING' && preg_match('/^Kelas\s*[12](?!\d)/i', $schoolClass->name)) {
                throw ValidationException::withMessages([
                    'subject_id' => 'Bahasa Inggris hanya untuk kelas 3 sampai 6.',
                ]);
            }
        }

        return $data;
    }
}