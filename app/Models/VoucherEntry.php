<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/** A dated voucher header with its party and item lines. */
class VoucherEntry extends Model
{
    /** @use HasFactory<\Database\Factories\VoucherEntryFactory> */
    use HasFactory;

    protected $fillable = [
        'voucher_id',
        'date',
        'voucher_no',
        'party_id',
        'authorized_by_user_id',
        'project_id',
        'note',
    ];

    public function voucher()
    {
        return $this->belongsTo(Voucher::class);
    }

    public function party()
    {
        return $this->belongsTo(Party::class);
    }

    public function authorizedBy()
    {
        return $this->belongsTo(User::class, 'authorized_by_user_id');
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function voucherItem()
    {
        return $this->hasMany(VoucherItem::class);
    }
}
