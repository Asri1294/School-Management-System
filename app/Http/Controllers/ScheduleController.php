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
    private array $namaHari = [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu'];

    public function index(Request $request)
    {
        $classes = SchoolClass::where('archived', 0)->orderBy('name')->get();
        $kelas = (int) $request->query('kelas', $classes->first()?->id);
        $semesterAwal = Schedule::where('archived', 0)->max('semester') ?? 1;
        $semester = (int) $request->query('semester', $semesterAwal);

        $schedules = Schedule::with('subject')
            ->where('archived', 0)
            ->where('class_id', $kelas)
            ->where('semester', $semester)
            ->orderBy('day')
            ->orderBy('start_time')
            ->get();

        $namaHari = $this->namaHari;

        return view('schedules.index', compact('classes', 'kelas', 'semester', 'schedules', 'namaHari'));
    }

    public function create(Request $request)
    {
        $schedule = new Schedule([
            'class_id' => $request->query('kelas'),
            'semester' => $request->query('semester', 1),
        ]);

        return view('schedules.add', $this->dataForm($schedule));
    }

    public function store(Request $request)
    {
        $schedule = Schedule::create($this->periksa($request));

        return $this->kembali($schedule, 'Jadwal berhasil ditambahkan.');
    }

    public function edit(Schedule $schedule)
    {
        abort_if($schedule->archived, 404);

        return view('schedules.edit', $this->dataForm($schedule));
    }

    public function update(Request $request, Schedule $schedule)
    {
        abort_if($schedule->archived, 404);

        $schedule->update($this->periksa($request, $schedule->id));

        return $this->kembali($schedule, 'Jadwal berhasil diperbarui.');
    }

    public function destroy(Schedule $schedule)
    {
        $schedule->update(['archived' => true]);

        return $this->kembali($schedule, 'Jadwal berhasil dihapus.');
    }

    private function dataForm(Schedule $schedule): array
    {
        return [
            'schedule' => $schedule,
            'classes' => SchoolClass::where('archived', 0)->orderBy('name')->get(),
            'subjects' => Subject::where('archived', 0)->orderBy('name')->get(),
            'namaHari' => $this->namaHari,
            'kegiatan' => Schedule::where('archived', 0)->whereNotNull('activity')
                ->distinct()->orderBy('activity')->pluck('activity'),
        ];
    }

    private function kembali(Schedule $schedule, string $pesan)
    {
        return redirect()->route('schedules.index', [
            'kelas' => $schedule->class_id,
            'semester' => $schedule->semester,
        ])->with('success', $pesan);
    }

    private function periksa(Request $request, ?int $abaikanId = null): array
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

        $bentrok = Schedule::where('archived', 0)
            ->where('class_id', $data['class_id'])
            ->where('semester', $data['semester'])
            ->where('day', $data['day'])
            ->where('start_time', '<', $data['end_time'])
            ->where('end_time', '>', $data['start_time'])
            ->when($abaikanId, fn ($q) => $q->where('id', '!=', $abaikanId))
            ->exists();

        if ($bentrok) {
            throw ValidationException::withMessages([
                'start_time' => 'Jam ini bentrok dengan jadwal lain di kelas dan hari yang sama.',
            ]);
        }

        if (!empty($data['subject_id'])) {
            $mapel = Subject::find($data['subject_id']);
            $kelas = SchoolClass::find($data['class_id']);

            if ($mapel->code === 'BING' && preg_match('/^Kelas\s*[12](?!\d)/i', $kelas->name)) {
                throw ValidationException::withMessages([
                    'subject_id' => 'Bahasa Inggris hanya untuk kelas 3 sampai 6.',
                ]);
            }
        }

        return $data;
    }
}