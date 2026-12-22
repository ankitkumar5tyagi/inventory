<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** A bill of materials, identified externally by its editable BOM number. */
class Bom extends Model
{
    protected $fillable = [
        'bom_number',
        'fg_name',
        'fg_model',
        'description',
    ];

    public function bomItems()
    {
        return $this->hasMany(BomItem::class);
    }

    public function projects()
    {
        return $this->hasMany(Project::class);
    }
}
