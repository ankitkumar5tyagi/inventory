<?php

use App\Models\Category;
use App\Models\Godown;
use App\Models\Group;
use App\Models\PartyGroup;
use App\Models\Uom;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;

uses(RefreshDatabase::class);

test('item metadata columns and party group type are available', function () {
    expect(Schema::hasColumns('items', [
        'purchase_price',
        'minimum_level',
        'sales_price',
        'physical_stock_verified_on',
        'gst_rate',
        'hsn_number',
        'main_supplier_id',
    ]))->toBeTrue()
        ->and(Schema::hasColumn('party_groups', 'type'))->toBeTrue();
});

test('party groups can be classified and item form only offers supplier parties', function () {
    $user = User::factory()->create();
    $supplierGroup = PartyGroup::create(['name' => 'Suppliers', 'type' => 'Supplier']);
    $customerGroup = PartyGroup::create(['name' => 'Customers', 'type' => 'Customer']);

    $supplierGroup->party()->create(['name' => 'Primary Supplier']);
    $customerGroup->party()->create(['name' => 'Retail Customer']);

    $this->actingAs($user)
        ->get(route('item.create'))
        ->assertOk()
        ->assertSee('Primary Supplier')
        ->assertDontSee('Retail Customer');

    $supplierResponse = $this->actingAs($user)
        ->post(route('item.store'), ['main_supplier_id' => $supplierGroup->party()->first()->id]);
    $supplierResponse->assertSessionHasErrors('code');
    $supplierResponse->assertSessionDoesntHaveErrors('main_supplier_id');

    $this->actingAs($user)
        ->post(route('item.store'), ['main_supplier_id' => $customerGroup->party()->first()->id])
        ->assertSessionHasErrors('main_supplier_id');

    $this->actingAs($user)
        ->post(route('partyGroup.store'), [
            'name' => 'Internal Teams',
            'type' => 'Internal Department',
        ])
        ->assertRedirect(route('partyGroup.index'));

    $this->assertDatabaseHas('party_groups', [
        'name' => 'Internal Teams',
        'type' => 'Internal Department',
    ]);
});

test('items can be filtered by search, category, group, godown, and status', function () {
    $user = User::factory()->create();
    $uom = Uom::create(['name' => 'PCS', 'description' => 'Pieces']);
    $activeGroup = Group::create(['name' => 'Active Group', 'description' => 'Active filter group']);
    $inactiveGroup = Group::create(['name' => 'Inactive Group', 'description' => 'Inactive filter group']);
    $activeCategory = Category::create(['name' => 'Active Category']);
    $inactiveCategory = Category::create(['name' => 'Inactive Category']);
    $activeGodown = Godown::create(['name' => 'Active Godown', 'description' => 'Active filter godown']);
    $inactiveGodown = Godown::create(['name' => 'Inactive Godown', 'description' => 'Inactive filter godown']);

    $user->item()->create([
        'code' => 'FILTER-ACTIVE',
        'name' => 'Searchable Active Item',
        'uom_id' => $uom->id,
        'group_id' => $activeGroup->id,
        'category_id' => $activeCategory->id,
        'godown_id' => $activeGodown->id,
        'status' => true,
    ]);
    $user->item()->create([
        'code' => 'FILTER-INACTIVE',
        'name' => 'Searchable Inactive Item',
        'uom_id' => $uom->id,
        'group_id' => $inactiveGroup->id,
        'category_id' => $inactiveCategory->id,
        'godown_id' => $inactiveGodown->id,
        'status' => false,
    ]);

    $this->actingAs($user)
        ->get(route('item.index', [
            'search' => 'Searchable',
            'category_id' => $activeCategory->id,
            'group_id' => $activeGroup->id,
            'godown_id' => $activeGodown->id,
            'status' => 'active',
        ]))
        ->assertOk()
        ->assertSee('FILTER-ACTIVE')
        ->assertDontSee('FILTER-INACTIVE')
        ->assertSee('value="Searchable"', false);

    $this->actingAs($user)
        ->get(route('item.index', ['search' => 'FILTER', 'status' => 'inactive']))
        ->assertOk()
        ->assertSee('FILTER-INACTIVE')
        ->assertDontSee('FILTER-ACTIVE');
});
