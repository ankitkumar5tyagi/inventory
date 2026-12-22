<?php

use App\Models\Bom;
use App\Models\Category;
use App\Models\Godown;
use App\Models\Group;
use App\Models\PartyGroup;
use App\Models\Project;
use App\Models\ProjectGroup;
use App\Models\Uom;
use App\Models\User;
use App\Models\Voucher;
use App\Models\VoucherEntry;
use App\Models\VoucherItem;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('voucher entries keep header attribution while each item has its own receiver', function () {
    $creator = User::factory()->create(['name' => 'Creator']);
    $authorizer = User::factory()->create(['name' => 'Authorizer']);
    $receiverA = User::factory()->create(['name' => 'Receiver A']);
    $receiverB = User::factory()->create(['name' => 'Receiver B']);

    $partyGroup = PartyGroup::create(['name' => 'Customers', 'type' => 'Customer']);
    $party = $partyGroup->party()->create(['name' => 'Attribution Customer']);
    $voucher = Voucher::create(['name' => 'Material Issue', 'type' => 'Outbound']);
    $bom = Bom::create([
        'bom_number' => 'BOM-ATTR',
        'fg_name' => 'Attribution Product',
        'fg_model' => 'Model ATTR',
    ]);
    $projectGroup = ProjectGroup::create(['name' => 'Attribution Group', 'description' => 'Test group']);
    $project = Project::create([
        'project_number' => 'PRJ-ATTR',
        'customer_id' => $party->id,
        'bom_id' => $bom->id,
        'project_group_id' => $projectGroup->id,
        'order_qty' => 1,
        'status' => 'Running',
    ]);

    $uom = Uom::create(['name' => 'PCS', 'description' => 'Pieces']);
    $group = Group::create(['name' => 'Attribution Group', 'description' => 'Test items']);
    $category = Category::create(['name' => 'Attribution Category']);
    $godown = Godown::create(['name' => 'Attribution Godown', 'description' => 'Test stock']);
    $item = $creator->item()->create([
        'code' => 'ATTR-ITEM',
        'name' => 'Attribution Item',
        'uom_id' => $uom->id,
        'group_id' => $group->id,
        'category_id' => $category->id,
        'godown_id' => (string) $godown->id,
        'status' => true,
    ]);

    $this->actingAs($creator)
        ->get(route('addVoucherEntry', ['voucher' => $voucher->id]))
        ->assertOk()
        ->assertSee('Authorized By')
        ->assertSee('Project Number')
        ->assertSee('data-quick-create-entity="project"', false)
        ->assertDontSee('href="'.route('users.create').'"', false)
        ->assertDontSee('+ Add User')
        ->assertDontSee('<label for="received_by_user_id">Received By:</label>', false)
        ->assertSee('Receiver A');

    $this->post(route('voucherEntry.store'), [
        'voucher_id' => $voucher->id,
        'date' => '2026-12-20',
        'voucher_no' => 'ISS-ATTR-001',
        'party_id' => $party->id,
        'authorized_by_user_id' => $authorizer->id,
        'project_id' => $project->id,
        'voucherItems' => [
            [
                'item_id' => $item->id,
                'quantity' => 2,
                'uom' => 'PCS',
                'rate' => 15,
                'received_by_user_id' => $receiverA->id,
            ],
            [
                'item_id' => $item->id,
                'quantity' => 3,
                'uom' => 'PCS',
                'rate' => 15,
                'received_by_user_id' => $receiverB->id,
            ],
        ],
    ])->assertRedirect(route('voucher.show', $voucher));

    $entry = VoucherEntry::with('voucherItem')->firstOrFail();
    $this->assertDatabaseHas('voucher_entries', [
        'id' => $entry->id,
        'authorized_by_user_id' => $authorizer->id,
        'project_id' => $project->id,
    ]);
    $this->assertDatabaseHas('voucher_items', [
        'voucher_entry_id' => $entry->id,
        'quantity' => 2,
        'received_by_user_id' => $receiverA->id,
    ]);
    $this->assertDatabaseHas('voucher_items', [
        'voucher_entry_id' => $entry->id,
        'quantity' => 3,
        'received_by_user_id' => $receiverB->id,
    ]);

    $this->get(route('voucherEntry.edit', $entry))
        ->assertOk()
        ->assertSee('name="authorized_by_user_id"', false)
        ->assertSee('name="project_id"', false)
        ->assertDontSee('name="received_by_user_id"', false)
        ->assertDontSee('voucherItems[0][authorized_by_user_id]', false)
        ->assertDontSee('voucherItems[0][project_id]', false)
        ->assertSee('data-quick-create-entity="project"', false)
        ->assertDontSee('href="'.route('users.create').'"', false)
        ->assertSee('value="'.$receiverA->id.'" selected', false)
        ->assertSee('value="'.$receiverB->id.'" selected', false);

    $this->get(route('voucherEntry.show', $entry))
        ->assertOk()
        ->assertSee('Authorizer')
        ->assertSee('PRJ-ATTR')
        ->assertSee('Receiver A')
        ->assertSee(route('project.show', $project))
        ->assertSee(route('item.show', $item))
        ->assertSee(route('users.edit', $creator));

    $this->get(route('voucherItem.create', ['voucher_entry_id' => $entry->id]))
        ->assertOk()
        ->assertSee('name="received_by_user_id"', false)
        ->assertSee('data-user-select', false)
        ->assertSee('option value="">Select User</option>', false)
        ->assertDontSee('name="authorized_by_user_id"', false)
        ->assertDontSee('name="project_id"', false)
        ->assertDontSee('value="'.$receiverA->id.'" selected', false);

    $this->post(route('voucherItem.store'), [
        'voucher_entry_id' => $entry->id,
        'item_id' => $item->id,
        'quantity' => 1,
        'uom' => 'PCS',
        'rate' => 15,
        'received_by_user_id' => $receiverA->id,
    ])->assertRedirect(route('voucherItem.index'));

    $standaloneLine = VoucherItem::orderByDesc('id')->firstOrFail();
    $this->get(route('voucherItem.edit', $standaloneLine))
        ->assertOk()
        ->assertSee('data-user-select', false)
        ->assertSee('value="'.$receiverA->id.'" selected', false);

    $this->put(route('voucherItem.update', $standaloneLine), [
        'voucher_entry_id' => $entry->id,
        'item_id' => $item->id,
        'quantity' => 1,
        'uom' => 'PCS',
        'rate' => 15,
        'received_by_user_id' => $receiverB->id,
    ])->assertRedirect(route('voucherItem.index'));

    $this->assertDatabaseHas('voucher_items', [
        'id' => $standaloneLine->id,
        'voucher_entry_id' => $entry->id,
        'quantity' => 1,
        'received_by_user_id' => $receiverB->id,
    ]);
});
