<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/** A stock quantity and rate recorded on a voucher entry. */
class VoucherItem extends Model
{
    /** @use HasFactory<\Database\Factories\TransactionFactory> */
    use HasFactory;

    protected $fillable = [
        'voucher_entry_id',
        'item_id',
        'quantity',
        'uom',
        'rate',
        'received_by_user_id',
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function voucherEntry()
    {
        return $this->belongsTo(VoucherEntry::class);
    }

    public function receivedBy()
    {
        return $this->belongsTo(User::class, 'received_by_user_id');
    }
}
