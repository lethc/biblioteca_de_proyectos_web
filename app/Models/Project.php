<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Pivot;

/* agregado */
use Illuminate\Database\Eloquent\Attributes\Fillable;
#[Fillable([
    'user_id',
    'group_id',
    'title',
    'description',
    'objectives',
    'repository_url',
    'status',
])]

class Project extends Model
{
    /**
     * @return BelongsTo<User, Project>
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<Group, Project>
     */
    public function group()
    {
        return $this->belongsTo(Group::class);
    }

    /**
     * @return BelongsToMany<Technology, Project, Pivot>
     */
    public function technologies()
    {
        return $this->belongsToMany(Technology::class);
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }
}
