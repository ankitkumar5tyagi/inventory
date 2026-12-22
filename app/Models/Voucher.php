<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/** An inbound or outbound voucher type. */
class Voucher extends Model
{
    /** @use HasFactory<\Database\Factories\VoucherFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
    ];

    public function voucherEntry()
    {
        return $this->hasMany(VoucherEntry::class);
    }
}
