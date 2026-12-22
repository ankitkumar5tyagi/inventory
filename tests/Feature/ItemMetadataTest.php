<?php

use App\Models\PartyGroup;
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
