<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Agenda extends Model
{
    protected $fillable = ['user_id', 'title', 'category', 'description', 'event_date', 'start_time', 'end_time', 'location', 'status'];

    protected function casts(): array
    {
        return ['event_date' => 'date'];
    }
}