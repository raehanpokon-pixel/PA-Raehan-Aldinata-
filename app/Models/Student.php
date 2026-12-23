<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    protected $fillable = ['homeroom_teacher_id', 'name', 'nis', 'nisn', 'class_name', 'gender', 'birth_date', 'parent_name', 'parent_phone', 'address', 'status'];

    protected function casts(): array
    {
        return ['birth_date' => 'date'];
    }

    public function homeroomTeacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'homeroom_teacher_id');
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(StudentAttendance::class);
    }
}