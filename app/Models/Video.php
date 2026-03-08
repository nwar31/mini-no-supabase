<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    protected $fillable = [
        'user_id', 'title', 'description', 'file_path', 
        'slug', 'file_size', 'is_public', 'views'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}