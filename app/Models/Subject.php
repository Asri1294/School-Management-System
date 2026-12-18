<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

class Subject extends Model
{
    protected $table = 'tbl_subjects';

    protected $fillable = ['code', 'name', 'archived'];

    protected function casts(): array
    {
        return ['archived' => 'boolean'];
    }

    public function teachers(): BelongsToMany
    {
        return $this->belongsToMany(
            Teacher::class, 'tbl_teacher_subjects', 'subject_id', 'teacher_id'
        )->withTimestamps();
    }
    
    public function getRouteKey(): string
    {
        return $this->id . '-' . Str::slug($this->name);
    }

    public function resolveRouteBinding($value, $field = null)
    {
        return $this->where('id', (int) $value)->first();
    }
}
