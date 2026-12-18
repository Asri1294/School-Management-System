<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

class Teacher extends Model
{
    protected $table = 'tbl_teachers';

    protected $fillable = [
        'user_id', 'nip', 'full_name', 'phone', 'archived',
    ];

    protected function casts(): array
    {
        return ['archived' => 'boolean'];
    }

    public function subjects(): BelongsToMany
    {
        return $this->belongsToMany(
            Subject::class, 'tbl_teacher_subjects', 'teacher_id', 'subject_id'
        )->withTimestamps();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function getRouteKey(): string
    {
        return $this->id . '-' . Str::slug($this->full_name);
    }

    public function resolveRouteBinding($value, $field = null)
    {
        return $this->where('id', (int) $value)->first();
    }
}
