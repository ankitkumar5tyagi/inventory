<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/** A typed group that classifies related parties. */
class PartyGroup extends Model
{
    /** @use HasFactory<\Database\Factories\PartyGroupFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
    ];

    public function party()
    {
        return $this->hasMany(Party::class);
    }
}
