<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/** A customer, supplier, employee, or other business party. */
class Party extends Model
{
    /** @use HasFactory<\Database\Factories\SupplierFactory> */
    use HasFactory;

    protected $fillable = [
        'partyGroup_id',
        'name',
        'email',
        'phone',
        'address',
        'company',
        'pan',
        'gst',
        'status',
    ];

    public function voucherEntry()
    {
        return $this->hasMany(VoucherEntry::class);
    }

    public function partyGroup()
    {
        return $this->belongsTo(PartyGroup::class);
    }

    public function projects()
    {
        return $this->hasMany(Project::class, 'customer_id');
    }

    public function suppliedItems()
    {
        return $this->hasMany(Item::class, 'main_supplier_id');
    }
}
