<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\Pivot;

/* agregado */
use Illuminate\Database\Eloquent\Attributes\Fillable;
#[Fillable([
    'name',
    'category',
])]

class Technology extends Model
{
    /**
     * @return BelongsToMany<Project, Technology, Pivot>
     */
    public function projects(): BelongsToMany
    {
        return $this->belongsToMany(Project::class);
    }
}
