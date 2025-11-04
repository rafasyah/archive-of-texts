<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Images extends Model
{
    protected $fillable = [
        'work_id',
        'chapter_id',
        'user_id',
        'image_url',
        'caption',
        'created_at'
    ];

    public function work()
    {
        return $this->belongsTo(works::class, 'work_id');
    }

    public function chapter()
    {
        return $this->belongsTo(Chapter::class, 'chapter_id');
    }

    public function scopeForWork($query, $workId)
    {
        return $query->where('work_id', $workId)->whereNull('chapter_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
