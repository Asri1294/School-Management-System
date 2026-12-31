<div class="form-row">
    <label for="class_id">Kelas <span class="required-mark">*</span></label>
    <select id="class_id" name="class_id" class="form-input" autofocus>
        @foreach ($classes as $class)
            <option value="{{ $class->id }}" @selected(old('class_id', $schedule->class_id) == $class->id)>{{ $class->name }} ({{ $class->academic_year }})</option>
        @endforeach
    </select>
    @error('class_id') <div class="form-error">{{ $message }}</div> @enderror
</div>

<div class="form-row">
    <label for="semester">Semester <span class="required-mark">*</span></label>
    <select id="semester" name="semester" class="form-input">
        <option value="1" @selected(old('semester', $schedule->semester) == 1)>Semester 1</option>
        <option value="2" @selected(old('semester', $schedule->semester) == 2)>Semester 2</option>
    </select>
    @error('semester') <div class="form-error">{{ $message }}</div> @enderror
</div>

<div class="form-row">
    <label for="day">Hari <span class="required-mark">*</span></label>
    <select id="day" name="day" class="form-input">
        @foreach ($dayNames as $dayNumber => $dayName)
            <option value="{{ $dayNumber }}" @selected(old('day', $schedule->day) == $dayNumber)>{{ $dayName }}</option>
        @endforeach
    </select>
    @error('day') <div class="form-error">{{ $message }}</div> @enderror
</div>

<div class="form-row">
    <label for="start_time">Jam Mulai <span class="required-mark">*</span></label>
    <input type="text" id="start_time" name="start_time" class="form-input" placeholder="Contoh: 07.30" autocomplete="off"
        value="{{ str_replace(':', '.', substr(old('start_time', $schedule->start_time) ?? '', 0, 5)) }}">
    @error('start_time') <div class="form-error">{{ $message }}</div> @enderror
</div>

<div class="form-row">
    <label for="end_time">Jam Selesai <span class="required-mark">*</span></label>
    <input type="text" id="end_time" name="end_time" class="form-input" placeholder="Contoh: 08.05" autocomplete="off"
        value="{{ str_replace(':', '.', substr(old('end_time', $schedule->end_time) ?? '', 0, 5)) }}">
    @error('end_time') <div class="form-error">{{ $message }}</div> @enderror
</div>

<p class="form-note">Isi salah satu: mata pelajaran atau kegiatan. <span class="required-mark">*</span></p>

<div class="form-row">
    <label for="subject_id">Mata Pelajaran</label>
    <select id="subject_id" name="subject_id" class="form-input">
        <option value="">Tidak ada (isi kegiatan)</option>
        @foreach ($subjects as $subject)
            <option value="{{ $subject->id }}" @selected(old('subject_id', $schedule->subject_id) == $subject->id)>{{ $subject->name }}</option>
        @endforeach
    </select>
    @error('subject_id') <div class="form-error">{{ $message }}</div> @enderror
</div>

<div class="form-row">
    <label for="activity">Kegiatan</label>
    <input type="text" id="activity" name="activity" class="form-input" maxlength="50" placeholder="Contoh: Istirahat"
        list="activity-list" autocomplete="off" value="{{ old('activity', $schedule->activity) }}">
    <datalist id="activity-list">
        @foreach ($activities as $item)
            <option value="{{ $item }}"></option>
        @endforeach
    </datalist>
    @error('activity') <div class="form-error">{{ $message }}</div> @enderror
</div>