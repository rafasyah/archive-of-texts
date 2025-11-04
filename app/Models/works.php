<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class works extends Model
{
    protected $fillable = [
        'title',
        'summary',
        'user_id',
        'language',
        'status',
        'chapter_count',
        'cover_image'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function chapters()
    {
        return $this->hasMany(Chapter::class, 'work_id');
    }

    public function comments()
    {
        return $this->hasMany(Comments::class, 'work_id');
    }

    public function images()
    {
        return $this->hasMany(Images::class, 'work_id');
    }

    public function tags()
    {
        return $this->belongsToMany(Tags::class, 'work_tags', 'work_id', 'tag_id');
    }
}
