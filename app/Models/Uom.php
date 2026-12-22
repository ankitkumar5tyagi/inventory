<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/** A unit of measure used by inventory items. */
class Uom extends Model
{
    /** @use HasFactory<\Database\Factories\UomFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
    ];

    public function item()
    {
        return $this->hasMany(Item::class);
    }
}
