<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bom extends Model
{
    protected $primaryKey = 'bom_number';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'bom_number',
        'fg_name',
        'fg_model',
        'description',
    ];

    public function bomItems()
    {
        return $this->hasMany(BomItem::class, 'bom_number', 'bom_number');
    }

    public function projects()
    {
        return $this->hasMany(Project::class, 'bom_number', 'bom_number');
    }
}
