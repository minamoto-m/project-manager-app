<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [
        'project_id',
        'title',
        'description',
        'priority',
        'due_date',
        'creater_id',
        'assignee_id',
    ];

    protected $casts = [
        'due_date' => 'datetime',
        'priority' => 'integer',
        'project_id' => 'integer',
        'creater_id' => 'integer',
        'assignee_id' => 'integer',
    ];
}
