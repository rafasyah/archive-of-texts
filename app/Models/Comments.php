<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comments extends Model
{
    protected $fillable = [
        'work_id',
        'user_id',
        'content',
        'created_at'
    ];

    public function work()
    {
        return $this->belongsTo(works::class, 'work_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
