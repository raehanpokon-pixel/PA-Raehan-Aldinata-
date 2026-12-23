<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LibraryBook extends Model
{
    protected $fillable = [
        'user_id', 'title', 'author', 'isbn', 'category', 'class_level',
        'pages', 'description', 'cover_path', 'file_path', 'downloads',
        'is_featured', 'status',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'downloads' => 'integer',
            'pages' => 'integer',
        ];
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}