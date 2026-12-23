<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TahfizRegistration extends Model
{
    protected $fillable = ['student_name', 'class_level', 'memorization_level', 'parent_phone', 'notes', 'status'];
}