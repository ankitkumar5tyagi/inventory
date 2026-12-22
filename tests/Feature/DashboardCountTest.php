<?php

use App\Models\PartyGroup;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('dashboard parties metric counts individual parties and links to their list', function () {
    $user = User::factory()->create();
    $customerGroup = PartyGroup::create(['name' => 'Customers', 'type' => 'Customer']);
    $supplierGroup = PartyGroup::create(['name' => 'Suppliers', 'type' => 'Supplier']);
    $customerGroup->party()->createMany([
        ['name' => 'Customer One'],
        ['name' => 'Customer Two'],
    ]);
    $supplierGroup->party()->create(['name' => 'Supplier One']);

    $this->actingAs($user)
        ->get('/')
        ->assertOk()
        ->assertSee('<span>Parties</span><strong>3</strong>', false)
        ->assertSee('href="'.route('party.index').'"', false);
});
