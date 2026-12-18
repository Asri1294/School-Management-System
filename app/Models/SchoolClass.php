<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class SchoolClass extends Model
{
    protected $table = 'tbl_classes';

    protected $fillable = ['name', 'academic_year', 'archived'];

    protected function casts(): array
    {
        return ['archived' => 'boolean'];
    }

    public function students(): HasMany
    {
        return $this->hasMany(Student::class, 'class_id');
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
