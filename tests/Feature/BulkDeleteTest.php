<?php

use App\Models\PartyGroup;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('bulk deletion skips referenced records and deletes unused selected records', function () {
    $user = User::factory()->create();
    $referencedGroup = PartyGroup::create(['name' => 'Referenced Customers', 'type' => 'Customer']);
    $party = $referencedGroup->party()->create(['name' => 'Example Customer']);
    $unusedGroup = PartyGroup::create(['name' => 'Unused Suppliers', 'type' => 'Supplier']);

    $this->actingAs($user)
        ->post(route('bulkDelete', ['entity' => 'partyGroup']), [
            'ids' => [$referencedGroup->id, $unusedGroup->id],
        ])
        ->assertRedirect(route('partyGroup.index'))
        ->assertSessionHas('error');

    $this->assertDatabaseHas('party_groups', ['id' => $referencedGroup->id]);
    $this->assertDatabaseHas('parties', ['id' => $party->id, 'party_group_id' => $referencedGroup->id]);
    $this->assertDatabaseMissing('party_groups', ['id' => $unusedGroup->id]);
});

test('bulk deletion requires the module delete permission', function () {
    $user = User::factory()->create([
        'is_admin' => false,
        'permissions' => ['party_groups.view'],
    ]);
    $group = PartyGroup::create(['name' => 'Protected Group', 'type' => 'Customer']);

    $this->actingAs($user)
        ->post(route('bulkDelete', ['entity' => 'partyGroup']), ['ids' => [$group->id]])
        ->assertForbidden();

    $this->assertDatabaseHas('party_groups', ['id' => $group->id]);
});
