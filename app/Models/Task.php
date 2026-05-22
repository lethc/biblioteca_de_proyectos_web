<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
/* agregado */
use Illuminate\Database\Eloquent\Attributes\Fillable;
#[Fillable([
    'project_id',
    'title',
    'description',
    'status',
    'progress',
    'start_date',
    'due_date',
])]
class Task extends Model
{
    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}
