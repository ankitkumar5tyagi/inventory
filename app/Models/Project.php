<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $primaryKey = 'project_number';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'project_number',
        'customer_id',
        'bom_number',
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
        return $this->belongsTo(Bom::class, 'bom_number', 'bom_number');
    }

    public function projectGroup()
    {
        return $this->belongsTo(ProjectGroup::class);
    }
}
