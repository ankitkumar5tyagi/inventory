<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BomItem extends Model
{
    protected $fillable = [
        'item_id',
        'consumption_per_unit',
        'bom_number',
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function bom()
    {
        return $this->belongsTo(Bom::class, 'bom_number', 'bom_number');
    }
}
