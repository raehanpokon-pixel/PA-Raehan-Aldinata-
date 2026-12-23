<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GalleryItem extends Model
{
    protected $fillable = ['user_id', 'title', 'category', 'image_path', 'caption'];
}