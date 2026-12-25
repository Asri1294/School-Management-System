<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Schedule extends Model
{
    protected $table = 'tbl_schedules';

    protected $fillable = [
        'class_id', 'subject_id', 'activity', 'semester',
        'day', 'start_time', 'end_time', 'archived',
    ];

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class, 'subject_id');
    }

    public function getRouteKey(): string
    {
        return $this->id . '-' . Str::slug($this->subject?->name ?? $this->activity);
    }

    public function resolveRouteBinding($value, $field = null)
    {
        return $this->where('id', (int) $value)->first();
    }
}
