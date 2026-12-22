<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/** Inventory item attributes and relationships to stock lookups and transactions. */
class Item extends Model
{
    /** @use HasFactory<\Database\Factories\ItemFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'physical_stock_verified_on' => 'date',
        ];
    }

    protected $fillable = [
        'code',
        'name',
        'uom_id',
        'description',
        'group_id',
        'category_id',
        'opening',
        'purchase_price',
        'minimum_level',
        'sales_price',
        'physical_stock_verified_on',
        'gst_rate',
        'hsn_number',
        'main_supplier_id',
        'godown_id',
        'location',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function uom()
    {
        return $this->belongsTo(Uom::class);
    }

    public function group()
    {
        return $this->belongsTo(Group::class);
    }

    public function godown()
    {
        return $this->belongsTo(Godown::class);
    }

    public function voucherItem()
    {
        return $this->hasMany(VoucherItem::class);
    }

    public function mainSupplier()
    {
        return $this->belongsTo(Party::class, 'main_supplier_id');
    }

    public function bomItems()
    {
        return $this->hasMany(BomItem::class);
    }
}
