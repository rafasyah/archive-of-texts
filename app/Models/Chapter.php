<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Chapter extends Model
{
    protected $fillable = [
        'work_id',
        'title',
        'content',
        'chapter_number'
    ];

    public function work()
    {
        return $this->belongsTo(works::class, 'work_id');
    }

    public function images()
    {
        return $this->hasMany(Images::class);
    }
}
