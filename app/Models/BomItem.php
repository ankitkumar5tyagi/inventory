<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** An inventory item and its per-unit consumption in a BOM. */
class BomItem extends Model
{
    protected $fillable = [
        'item_id',
        'bom_id',
        'consumption_per_unit',
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function bom()
    {
        return $this->belongsTo(Bom::class);
    }
}
