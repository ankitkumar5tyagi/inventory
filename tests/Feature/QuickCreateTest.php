<?php

use App\Models\Bom;
use App\Models\Category;
use App\Models\Godown;
use App\Models\Group;
use App\Models\PartyGroup;
use App\Models\ProjectGroup;
use App\Models\Uom;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('quick create configurations are available to authenticated users', function () {
    $user = User::factory()->create();

    $this->get(route('quickCreate.config', 'item'))
        ->assertRedirect(route('login'));

    $this->actingAs($user);

    foreach ([
        'category',
        'group',
        'uom',
        'godown',
        'party_group',
        'party',
        'customer',
        'supplier',
        'bom',
        'project_group',
        'project',
        'voucher',
        'item',
        'voucher_entry',
    ] as $entity) {
        $this->getJson(route('quickCreate.config', $entity))->assertOk();
    }

    $this->getJson(route('quickCreate.config', 'item'))
        ->assertOk()
        ->assertJsonPath('title', 'Item')
        ->assertJsonPath('fields.2.quickCreate', 'uom')
        ->assertJsonPath('fields.3.quickCreate', 'group')
        ->assertJsonPath('fields.4.quickCreate', 'category')
        ->assertJsonPath('fields.5.quickCreate', 'godown');

    $this->getJson(route('quickCreate.config', 'customer'))
        ->assertOk()
        ->assertJsonPath('fields.0.quickCreate', 'party_group')
        ->assertJsonPath('fields.0.quickCreateDefaultType', 'Customer');

    $this->getJson(route('quickCreate.config', ['entity' => 'party_group', 'default_type' => 'Customer']))
        ->assertOk()
        ->assertJsonPath('fields.1.type', 'hidden')
        ->assertJsonPath('fields.1.name', 'type')
        ->assertJsonPath('fields.1.value', 'Customer');

    $this->getJson(route('quickCreate.config', 'party_group'))
        ->assertOk()
        ->assertJsonPath('fields.1.options.0.value', 'Customer')
        ->assertJsonPath('fields.1.options.0.label', 'Customer');

    $this->getJson(route('quickCreate.config', 'voucher'))
        ->assertOk()
        ->assertJsonPath('fields.1.options.0.value', 'Inbound')
        ->assertJsonPath('fields.1.options.0.label', 'Inbound');

    $this->getJson(route('quickCreate.config', 'supplier'))
        ->assertOk()
        ->assertJsonPath('fields.0.quickCreateDefaultType', 'Supplier');

    $this->getJson(route('quickCreate.config', 'project'))
        ->assertOk()
        ->assertJsonPath('title', 'Project')
        ->assertJsonPath('fields.1.quickCreate', 'customer')
        ->assertJsonPath('fields.2.quickCreate', 'bom')
        ->assertJsonPath('fields.3.quickCreate', 'project_group')
        ->assertJsonPath('fields.7.options.0.value', 'Not Started');

    $this->getJson(route('quickCreate.config', 'voucher_entry'))
        ->assertOk()
        ->assertJsonPath('fields.0.quickCreate', 'voucher')
        ->assertJsonPath('fields.3.quickCreate', 'party')
        ->assertJsonPath('fields.5.quickCreate', 'item');
});

test('projects can be quick-created and return a selectable project number', function () {
    $user = User::factory()->create();
    $partyGroup = PartyGroup::create(['name' => 'Project Customers', 'type' => 'Customer']);
    $customer = $partyGroup->party()->create(['name' => 'Quick Project Customer']);
    $bom = Bom::create([
        'bom_number' => 'QUICK-BOM',
        'fg_name' => 'Quick Product',
        'fg_model' => 'Model Q',
    ]);
    $projectGroup = ProjectGroup::create(['name' => 'Quick Projects', 'description' => 'Quick create']);

    $this->actingAs($user)
        ->postJson(route('project.store'), [
            'project_number' => 'QUICK-PROJECT',
            'customer_id' => $customer->id,
            'bom_number' => $bom->bom_number,
            'project_group_id' => $projectGroup->id,
            'order_qty' => 10,
            'status' => 'Not Started',
        ])
        ->assertCreated()
        ->assertJsonPath('label', 'QUICK-PROJECT');

    $this->assertDatabaseHas('projects', [
        'project_number' => 'QUICK-PROJECT',
        'bom_id' => $bom->id,
    ]);
});

test('quick-created party groups, parties, and items return selectable records', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $partyGroup = $this->postJson(route('partyGroup.store'), [
        'name' => 'Quick Suppliers',
        'type' => 'Supplier',
    ])->assertCreated()
        ->assertJsonPath('label', 'Quick Suppliers')
        ->json('value');

    $this->postJson(route('party.store'), [
        'party_group_id' => $partyGroup,
        'name' => 'Quick Supplier',
        'status' => '1',
    ])->assertCreated()
        ->assertJsonPath('label', 'Quick Supplier');

    $uom = Uom::create(['name' => 'Each', 'description' => 'Each item']);
    $group = Group::create(['name' => 'General', 'description' => 'General items']);
    $category = Category::create(['name' => 'General']);
    $godown = Godown::create(['name' => 'Main', 'description' => 'Main storage']);

    $this->postJson(route('item.store'), [
        'code' => 'QUICK-ITEM',
        'name' => 'Quick Item',
        'uom_id' => $uom->id,
        'group_id' => $group->id,
        'category_id' => $category->id,
        'godown_id' => $godown->id,
        'status' => '1',
    ])->assertCreated()
        ->assertJsonPath('label', 'QUICK-ITEM — Quick Item')
        ->assertJsonPath('uom', 'Each');
});
