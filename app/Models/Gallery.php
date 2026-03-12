<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    protected $table = 'gallery';

    protected $fillable = [
        'title', 'description', 'type', 'file_path', 'thumbnail', 'category', 'likes_count', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function likes()
    {
        return $this->belongsToMany(User::class, 'gallery_likes')->withTimestamps();
    }
}
