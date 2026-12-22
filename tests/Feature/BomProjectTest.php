<?php

use App\Models\Bom;
use App\Models\BomItem;
use App\Models\Category;
use App\Models\Godown;
use App\Models\Group;
use App\Models\PartyGroup;
use App\Models\Project;
use App\Models\ProjectGroup;
use App\Models\Uom;
use App\Models\User;
use App\Models\Voucher;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('bom, project group, and project records can be created and linked', function () {
    $user = User::factory()->create();
    $customerGroup = PartyGroup::create(['name' => 'Customers', 'type' => 'Customer']);
    $customer = $customerGroup->party()->create(['name' => 'Example Customer']);
    $bom = Bom::create([
        'bom_number' => 'BOM-100',
        'fg_name' => 'Finished Unit',
        'fg_model' => 'Model A',
    ]);
    $bomId = $bom->id;
    $projectGroup = ProjectGroup::create(['name' => 'Group A', 'description' => 'First group']);
    $category = Category::create(['name' => 'Fasteners']);
    $uom = Uom::create(['name' => 'Piece', 'description' => 'Individual piece']);
    $group = Group::create(['name' => 'Hardware', 'description' => 'Hardware items']);
    $godown = Godown::create(['name' => 'Main', 'description' => 'Main warehouse']);
    $item = $user->item()->create([
        'code' => 'ITEM-100',
        'name' => 'Bolt',
        'uom_id' => $uom->id,
        'group_id' => $group->id,
        'category_id' => $category->id,
        'godown_id' => (string) $godown->id,
        'status' => true,
    ]);
    $supplierGroup = PartyGroup::create(['name' => 'Suppliers', 'type' => 'Supplier']);
    $supplier = $supplierGroup->party()->create(['name' => 'Parts Supplier']);
    $item->update(['main_supplier_id' => $supplier->id]);
    $this->actingAs($user)
        ->post(route('bomItem.store'), [
            'item_id' => $item->id,
            'bom_number' => $bom->bom_number,
            'consumption_per_unit' => 4,
        ])
        ->assertRedirect(route('bom.show', $bom));
    $bomItem = BomItem::firstOrFail();

    $this->actingAs($user)
        ->get(route('bom.show', $bom))
        ->assertOk()
        ->assertSee('Bolt')
        ->assertSee('Consumption per Unit');
    $this->actingAs($user)->get(route('bomItem.index'))->assertOk()->assertSee('BOM-100');
    $this->actingAs($user)->get(route('project.create'))->assertOk()->assertSee('Example Customer');
    $this->actingAs($user)
        ->get(route('project.index', ['view' => 'groups']))
        ->assertOk()
        ->assertSee('Group A');
    $this->actingAs($user)->get(route('category.show', $category))
        ->assertOk()
        ->assertSee(route('item.show', $item))
        ->assertSee(route('uom.show', $uom))
        ->assertSee(route('group.show', $group));
    $this->actingAs($user)->get(route('group.show', $group))
        ->assertOk()
        ->assertSee(route('category.show', $category))
        ->assertSee(route('uom.show', $uom));
    $this->actingAs($user)->get(route('godown.show', $godown))
        ->assertOk()
        ->assertSee(route('item.show', $item))
        ->assertSee(route('category.show', $category))
        ->assertSee(route('uom.show', $uom));
    $this->actingAs($user)->get(route('uom.show', $uom))
        ->assertOk()
        ->assertSee(route('item.show', $item))
        ->assertSee(route('category.show', $category))
        ->assertSee(route('group.show', $group));

    $response = $this->actingAs($user)->post(route('project.store'), [
        'project_number' => 'PRJ-100',
        'customer_id' => $customer->id,
        'bom_number' => $bom->bom_number,
        'project_group_id' => $projectGroup->id,
        'order_qty' => 25,
        'start_date' => '2026-12-01',
        'closed_date' => '',
        'status' => 'Running',
    ]);

    $response->assertRedirect(route('project.index'));
    $project = Project::where('project_number', 'PRJ-100')->firstOrFail();
    $voucher = Voucher::create(['name' => 'Project Issue', 'type' => 'Outbound']);
    $entry = $user->voucherEntry()->create([
        'voucher_id' => $voucher->id,
        'date' => '2026-12-10',
        'voucher_no' => 'PRJ-ISSUE-100',
        'party_id' => $customer->id,
        'project_id' => $project->id,
    ]);
    $projectId = $project->id;
    $this->assertDatabaseHas('projects', [
        'id' => $projectId,
        'project_number' => 'PRJ-100',
        'customer_id' => $customer->id,
        'bom_id' => $bomId,
        'status' => 'Running',
    ]);
    $this->actingAs($user)
        ->get(route('project.index', ['view' => 'groups']))
        ->assertOk()
        ->assertSee('project-group-card')
        ->assertSee('PRJ-100');

    $this->actingAs($user)
        ->get(route('project.show', $project))
        ->assertOk()
        ->assertSee('Required for Order')
        ->assertSee('100.0000')
        ->assertSee(route('item.show', $item))
        ->assertSee(route('voucherEntry.show', $entry));
    $this->actingAs($user)
        ->get(route('party.show', $customer))
        ->assertOk()
        ->assertSee(route('project.show', $project))
        ->assertSee(route('bom.show', $bom))
        ->assertSee(route('projectGroup.show', $projectGroup));
    $this->actingAs($user)
        ->get(route('party.show', $supplier))
        ->assertOk()
        ->assertSee('Items supplied by this party')
        ->assertSee(route('item.show', $item));
    $this->actingAs($user)
        ->get(route('projectGroup.show', $projectGroup))
        ->assertOk()
        ->assertSee(route('project.show', $project))
        ->assertSee(route('project.edit', $project))
        ->assertSee(route('project.destroy', $project));

    $this->actingAs($user)
        ->put(route('bom.update', $bom), [
            'bom_number' => 'BOM-101',
            'fg_name' => 'Finished Unit',
            'fg_model' => 'Model A',
        ])
        ->assertRedirect(route('bom.show', $bom));

    $this->assertDatabaseHas('boms', [
        'id' => $bomId,
        'bom_number' => 'BOM-101',
    ]);
    $this->assertDatabaseHas('bom_items', [
        'id' => $bomItem->id,
        'bom_id' => $bomId,
    ]);
    $this->assertDatabaseHas('projects', [
        'id' => $projectId,
        'project_number' => 'PRJ-100',
        'bom_id' => $bomId,
    ]);

    $this->actingAs($user)
        ->get(route('project.edit', $project))
        ->assertOk()
        ->assertSee('PRJ-100');

    $this->actingAs($user)
        ->put(route('project.update', $project), [
            'project_number' => 'PRJ-101',
            'customer_id' => $customer->id,
            'bom_number' => 'BOM-101',
            'project_group_id' => $projectGroup->id,
            'order_qty' => 25,
            'start_date' => '2026-12-01',
            'closed_date' => '2026-12-20',
            'status' => 'Closed',
        ])
        ->assertRedirect(route('project.show', $project));

    $this->assertDatabaseHas('projects', [
        'id' => $projectId,
        'project_number' => 'PRJ-101',
        'status' => 'Closed',
    ]);
    expect(Project::findOrFail($projectId)->closed_date->toDateString())->toBe('2026-12-20');
});

test('project creation rejects parties that are not classified as customers', function () {
    $user = User::factory()->create();
    $supplierGroup = PartyGroup::create(['name' => 'Suppliers', 'type' => 'Supplier']);
    $supplier = $supplierGroup->party()->create(['name' => 'Example Supplier']);
    $bom = Bom::create(['bom_number' => 'BOM-200', 'fg_name' => 'Unit']);
    $projectGroup = ProjectGroup::create(['name' => 'Group B']);

    $this->actingAs($user)
        ->post(route('project.store'), [
            'project_number' => 'PRJ-200',
            'customer_id' => $supplier->id,
            'bom_number' => $bom->bom_number,
            'project_group_id' => $projectGroup->id,
            'order_qty' => 1,
            'status' => 'Not Started',
        ])
        ->assertSessionHasErrors('customer_id');
});

test('project groups are managed within the projects section', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('project.index'))
        ->assertOk()
        ->assertSee('Project Groups')
        ->assertSee('Recorded Projects')
        ->assertDontSee('project-section-tabs', false)
        ->assertDontSee('project-group-filters', false);

    $this->get(route('project.create'))
        ->assertOk()
        ->assertDontSee('Create at least one Customer-type party group and party, BOM, and Project Group before creating a project.')
        ->assertSee('Add Customer')
        ->assertSee('Add Project Group');

    $this->get(route('projectGroup.index'))
        ->assertRedirect(route('project.index'));
});

test('project group details filter projects by their current statuses', function () {
    $user = User::factory()->create();
    $customerGroup = PartyGroup::create(['name' => 'Customers', 'type' => 'Customer']);
    $customer = $customerGroup->party()->create(['name' => 'Filter Customer']);
    $bom = Bom::create(['bom_number' => 'BOM-STATUS', 'fg_name' => 'Unit']);
    $projectGroup = ProjectGroup::create(['name' => 'Status Group']);

    Project::create([
        'project_number' => 'PRJ-RUNNING',
        'customer_id' => $customer->id,
        'bom_id' => $bom->id,
        'project_group_id' => $projectGroup->id,
        'order_qty' => 1,
        'status' => 'Running',
    ]);
    Project::create([
        'project_number' => 'PRJ-NEW',
        'customer_id' => $customer->id,
        'bom_id' => $bom->id,
        'project_group_id' => $projectGroup->id,
        'order_qty' => 1,
        'status' => 'Not Started',
    ]);

    $this->actingAs($user)
        ->get(route('projectGroup.show', $projectGroup))
        ->assertOk()
        ->assertSee('All Statuses')
        ->assertSee('Running')
        ->assertSee('Not Started')
        ->assertSee('PRJ-RUNNING')
        ->assertSee('PRJ-NEW');

    $this->get(route('projectGroup.show', ['projectGroup' => $projectGroup, 'status' => 'Running']))
        ->assertOk()
        ->assertSee('PRJ-RUNNING')
        ->assertDontSee('PRJ-NEW');
});

test('projects page shows all groups and all recorded projects without group filters', function () {
    $user = User::factory()->create();
    $customerGroup = PartyGroup::create(['name' => 'Customers', 'type' => 'Customer']);
    $customer = $customerGroup->party()->create(['name' => 'Example Customer']);
    $bom = Bom::create(['bom_number' => 'BOM-FILTER', 'fg_name' => 'Finished Unit']);
    $firstGroup = ProjectGroup::create(['name' => 'Assembly']);
    $secondGroup = ProjectGroup::create(['name' => 'Packaging']);
    Project::create([
        'project_number' => 'PRJ-ASSEMBLY',
        'customer_id' => $customer->id,
        'bom_id' => $bom->id,
        'project_group_id' => $firstGroup->id,
        'order_qty' => 10,
        'status' => 'Running',
    ]);
    Project::create([
        'project_number' => 'PRJ-PACKAGING',
        'customer_id' => $customer->id,
        'bom_id' => $bom->id,
        'project_group_id' => $secondGroup->id,
        'order_qty' => 5,
        'status' => 'Not Started',
    ]);

    $this->actingAs($user)
        ->get(route('project.index'))
        ->assertOk()
        ->assertSee('Assembly')
        ->assertSee('Packaging')
        ->assertSee('PRJ-ASSEMBLY')
        ->assertSee('PRJ-PACKAGING')
        ->assertSee('Recorded Projects')
        ->assertDontSee('project-group-filters', false);

    $this->get(route('project.index', ['group' => $firstGroup->id]))
        ->assertOk()
        ->assertSee('PRJ-ASSEMBLY')
        ->assertSee('PRJ-PACKAGING');
});
