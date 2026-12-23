<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TeacherProfile extends Model
{
    protected $fillable = ['user_id', 'full_name', 'nip', 'position', 'subject', 'phone', 'bio', 'status'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}