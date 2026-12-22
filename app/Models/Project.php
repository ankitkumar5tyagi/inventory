<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** A project with stable database links and editable business identifiers. */
class Project extends Model
{
    protected $fillable = [
        'project_number',
        'customer_id',
        'bom_id',
        'project_group_id',
        'order_qty',
        'start_date',
        'closed_date',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'closed_date' => 'date',
        ];
    }

    public function customer()
    {
        return $this->belongsTo(Party::class, 'customer_id');
    }

    public function bom()
    {
        return $this->belongsTo(Bom::class);
    }

    public function projectGroup()
    {
        return $this->belongsTo(ProjectGroup::class);
    }

    public function voucherEntry()
    {
        return $this->hasMany(VoucherEntry::class);
    }
}
