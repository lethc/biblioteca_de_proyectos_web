<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/* agregado */
use Illuminate\Database\Eloquent\Attributes\Fillable;
#[Fillable(['name', 'description'])]

class Group extends Model
{
    /**
     * @return HasMany<Project, Technology>
     */
    public function projects()
    {
        return $this->hasMany(Project::class);
    }
}
