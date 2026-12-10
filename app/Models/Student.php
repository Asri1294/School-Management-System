<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Student extends Model
{
    protected $table = 'tbl_students';

    protected $fillable = [
        'user_id', 'class_id', 'nis', 'full_name',
        'date_of_birth', 'status', 'photo', 'archived',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'archived' => 'boolean',
        ];
    }

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
