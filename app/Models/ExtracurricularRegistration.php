<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExtracurricularRegistration extends Model
{
    protected $fillable = ['student_name', 'nisn', 'class_name', 'parent_phone', 'first_choice', 'second_choice', 'motivation', 'agreement', 'status'];

    protected function casts(): array
    {
        return ['agreement' => 'boolean'];
    }
}