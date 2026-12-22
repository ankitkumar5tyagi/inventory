<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/** An application user and owner of created inventory and vouchers. */
class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'is_admin',
        'is_active',
        'permissions',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
            'is_active' => 'boolean',
            'permissions' => 'array',
        ];
    }

    public function canAccess(string $permission): bool
    {
        return $this->is_active
            && ($this->is_admin || in_array($permission, $this->permissions ?? [], true));
    }

    public function landingUrl(): string
    {
        $destinations = [
            'dashboard.view' => url('/'),
            'items.view' => route('item.index'),
            'categories.view' => route('category.index'),
            'groups.view' => route('group.index'),
            'units.view' => route('uom.index'),
            'godowns.view' => route('godown.index'),
            'parties.view' => route('party.index'),
            'party_groups.view' => route('partyGroup.index'),
            'voucher_types.view' => route('voucher.index'),
            'voucher_entries.view' => route('voucherEntry.index'),
            'voucher_items.view' => route('voucherItem.index'),
            'boms.view' => route('bom.index'),
            'bom_items.view' => route('bomItem.index'),
            'projects.view' => route('project.index'),
            'project_groups.view' => route('projectGroup.index'),
        ];

        foreach ($destinations as $permission => $destination) {
            if ($this->canAccess($permission)) {
                return $destination;
            }
        }

        return route('profile.edit');
    }

    public function item()
    {
        return $this->hasMany(Item::class);
    }

    public function voucherItem()
    {
        return $this->hasMany(VoucherItem::class);
    }

    public function voucherEntry()
    {
        return $this->hasMany(VoucherEntry::class);
    }
}
