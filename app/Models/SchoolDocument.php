<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SchoolDocument extends Model
{
    protected $fillable = [
        'user_id', 'slug', 'title', 'category', 'description',
        'file_path', 'downloads', 'status',
    ];

    protected function casts(): array
    {
        return ['downloads' => 'integer'];
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}