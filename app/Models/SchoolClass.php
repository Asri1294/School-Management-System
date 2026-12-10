<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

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
}
