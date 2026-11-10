<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaskCompletion extends Model
{
    protected $fillable = ['task_id', 'user_id', 'completed_on'];

    protected $casts = [
        'completed_on' => 'date',
    ];

    public function task()
    {
        return $this->belongsTo(Task::class);
    }
}
