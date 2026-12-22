<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** A named group of projects. */
class ProjectGroup extends Model
{
    protected $fillable = [
        'name',
        'description',
    ];

    public function projects()
    {
        return $this->hasMany(Project::class);
    }
}
