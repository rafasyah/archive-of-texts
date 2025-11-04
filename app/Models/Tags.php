<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tags extends Model
{
    protected $fillable = [
        'name',
        'type'
    ];

    public function works()
    {
        return $this->belongsToMany(works::class, 'work_tags', 'tag_id', 'work_id');
    }
}
