<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subject extends Model
{
    protected $table = 'tbl_subjects';

    protected $fillable = ['code', 'name', 'archived'];

    protected function casts(): array
    {
        return ['archived' => 'boolean'];
    }

    public function teachers(): HasMany
    {
        return $this->hasMany(Teacher::class, 'subject_id');
    }
}
