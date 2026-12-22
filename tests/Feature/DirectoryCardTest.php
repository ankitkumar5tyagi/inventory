<?php

use App\Models\Category;
use App\Models\Group;
use App\Models\PartyGroup;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('groups categories and parties use responsive directory cards', function () {
    $user = User::factory()->create();
    $group = Group::create(['name' => 'Hardware', 'description' => 'Hardware items']);
    $category = Category::create(['name' => 'Fasteners', 'description' => 'Bolts and screws']);
    $partyGroup = PartyGroup::create(['name' => 'Customers', 'type' => 'Customer']);
    $supplierGroup = PartyGroup::create(['name' => 'Hydraulic Suppliers', 'type' => 'Supplier']);
    $party = $partyGroup->party()->create([
        'name' => 'Example Customer',
        'email' => 'customer@example.test',
        'status' => true,
    ]);

    $this->actingAs($user)
        ->get(route('group.index'))
        ->assertOk()
        ->assertSee('directory-card-grid')
        ->assertSee('Hardware')
        ->assertSee(route('group.show', $group));

    $this->get(route('category.index'))
        ->assertOk()
        ->assertSee('directory-card-grid')
        ->assertSee('Fasteners')
        ->assertSee(route('category.show', $category));

    $this->get(route('partyGroup.index'))
        ->assertOk()
        ->assertSee('directory-card-grid')
        ->assertSee('Customers')
        ->assertSee('Hydraulic Suppliers')
        ->assertSee('All Groups')
        ->assertSee('Supplier')
        ->assertSee(route('partyGroup.show', $partyGroup))
        ->assertDontSee(route('partyGroup.create'), false);

    $this->get(route('partyGroup.show', $partyGroup))
        ->assertOk()
        ->assertSee(route('addParty', ['partyGroup' => $partyGroup->id]), false)
        ->assertSee('Add Party')
        ->assertSee('Example Customer')
        ->assertSee('Email');
    $this->get(route('addParty', ['partyGroup' => $partyGroup->id]))
        ->assertOk()
        ->assertSee('Add Party');
    $this->get(route('partyGroup.show', $supplierGroup))
        ->assertOk()
        ->assertSee('No parties in this group yet.');

    $this->get(route('partyGroup.index', ['type' => 'Supplier']))
        ->assertOk()
        ->assertSee('Hydraulic Suppliers')
        ->assertDontSee('Customers');

    $this->get(route('party.index'))
        ->assertOk()
        ->assertSee('directory-card-grid')
        ->assertSee('Example Customer')
        ->assertSee('customer@example.test')
        ->assertSee(route('partyGroup.show', $partyGroup))
        ->assertSee(route('party.show', $party));

    $this->get(route('party.edit', $party))
        ->assertOk()
        ->assertSee('<select name="party_group_id"', false)
        ->assertSee('Customers (Customer)')
        ->assertSee('value="'.$partyGroup->id.'" selected', false);
});
