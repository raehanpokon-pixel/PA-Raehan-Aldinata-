<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentSuggestion extends Model
{
    protected $fillable = ['student_name', 'class_name', 'category', 'message', 'is_anonymous', 'status'];

    protected function casts(): array
    {
        return ['is_anonymous' => 'boolean'];
    }
}