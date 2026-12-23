<?php

use App\Models\Category;
use App\Models\Godown;
use App\Models\Group;
use App\Models\PartyGroup;
use App\Models\Uom;
use App\Models\User;
use App\Models\Voucher;
use App\Models\VoucherEntry;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('voucher index displays voucher types as cards', function () {
    $user = User::factory()->create();
    $voucher = Voucher::create([
        'name' => 'Purchase Voucher',
        'type' => 'Inbound',
    ]);

    $this->actingAs($user)
        ->get(route('voucher.index'))
        ->assertOk()
        ->assertSee('voucher-card-grid')
        ->assertSee('Purchase Voucher')
        ->assertSee('Inbound · 0 entries')
        ->assertSee('Recorded Vouchers')
        ->assertDontSee('voucher-group-filter');
});

test('voucher entry create selects a type before rendering the entry form', function () {
    $user = User::factory()->create();
    $voucher = Voucher::create(['name' => 'Purchase Voucher', 'type' => 'Inbound']);

    $this->actingAs($user)
        ->get(route('voucherEntry.create'))
        ->assertOk()
        ->assertSee('Select Voucher Type')
        ->assertSee('Purchase Voucher')
        ->assertSee(route('addVoucherEntry', ['voucher' => $voucher->id]), false);

    $this->get(route('addVoucherEntry', ['voucher' => $voucher->id]))
        ->assertOk()
        ->assertSee('Create New Purchase Voucher')
        ->assertSee('name="voucher_id" value="'.$voucher->id.'"', false);
});

test('voucher entry create explains when no voucher types exist', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('voucherEntry.create'))
        ->assertOk()
        ->assertSee('No voucher types are available')
        ->assertSee('Create Voucher Type');
});

test('voucher index shows all voucher types and recorded entries below the cards', function () {
    $user = User::factory()->create();
    $purchase = Voucher::create(['name' => 'Purchase Voucher', 'type' => 'Inbound']);
    $sales = Voucher::create(['name' => 'Sales Voucher', 'type' => 'Outbound']);
    $partyGroup = PartyGroup::create(['name' => 'Customers', 'type' => 'Customer']);
    $party = $partyGroup->party()->create(['name' => 'Example Customer']);
    $user->voucherEntry()->create([
        'voucher_id' => $purchase->id,
        'date' => '2026-12-01',
        'voucher_no' => 'PUR-001',
        'party_id' => $party->id,
    ]);
    $user->voucherEntry()->create([
        'voucher_id' => $sales->id,
        'date' => '2026-12-02',
        'voucher_no' => 'SAL-001',
        'party_id' => $party->id,
    ]);

    $this->actingAs($user)
        ->get(route('voucher.index', ['group' => 'Inbound']))
        ->assertOk()
        ->assertSee('Purchase Voucher')
        ->assertSee('Sales Voucher')
        ->assertSee('PUR-001')
        ->assertSee('SAL-001')
        ->assertSee('Example Customer')
        ->assertDontSee('voucher-group-filter');
});

test('voucher details show the related voucher entries', function () {
    $user = User::factory()->create();
    $partyGroup = PartyGroup::create(['name' => 'Customers', 'type' => 'Customer']);
    $party = $partyGroup->party()->create(['name' => 'Example Customer']);
    $voucher = Voucher::create(['name' => 'Purchase Voucher', 'type' => 'Inbound']);
    $user->voucherEntry()->create([
        'voucher_id' => $voucher->id,
        'date' => '2026-12-01',
        'voucher_no' => 'PUR-001',
        'party_id' => $party->id,
        'note' => 'First related entry',
    ]);

    $this->actingAs($user)
        ->get(route('voucher.show', $voucher))
        ->assertOk()
        ->assertSee('Voucher details and related entries')
        ->assertSee('Related entries')
        ->assertSee('PUR-001')
        ->assertSee('Example Customer')
        ->assertSee('First related entry');
});

test('dashboard voucher count reflects entries rather than voucher groups', function () {
    $user = User::factory()->create();
    $purchase = Voucher::create(['name' => 'Purchase', 'type' => 'Inbound']);
    Voucher::create(['name' => 'Issue', 'type' => 'Outbound']);
    $partyGroup = PartyGroup::create(['name' => 'Customers', 'type' => 'Customer']);
    $party = $partyGroup->party()->create(['name' => 'Count Test Party']);
    $user->voucherEntry()->create([
        'voucher_id' => $purchase->id,
        'date' => '2026-12-10',
        'voucher_no' => 'PUR-COUNT',
        'party_id' => $party->id,
    ]);

    $this->actingAs($user)
        ->get('/')
        ->assertOk()
        ->assertSee('<span>Vouchers</span><strong>1</strong>', false)
        ->assertSee('href="'.route('voucher.index').'"', false);
});

test('voucher entry create and update persist only validated item lines', function () {
    $user = User::factory()->create();
    $partyGroup = PartyGroup::create(['name' => 'Suppliers', 'type' => 'Supplier']);
    $party = $partyGroup->party()->create(['name' => 'Example Supplier']);
    $voucher = Voucher::create(['name' => 'Purchase', 'type' => 'Inbound']);
    $uom = Uom::create(['name' => 'PCS', 'description' => 'Pieces']);
    $group = Group::create(['name' => 'General', 'description' => 'General items']);
    $category = Category::create(['name' => 'General']);
    $godown = Godown::create(['name' => 'Main', 'description' => 'Main storage']);
    $item = $user->item()->create([
        'code' => 'VOUCHER-ITEM',
        'name' => 'Test item',
        'uom_id' => $uom->id,
        'group_id' => $group->id,
        'category_id' => $category->id,
        'godown_id' => $godown->id,
        'status' => true,
    ]);

    $this->actingAs($user)
        ->post(route('voucherEntry.store'), [
            'voucher_id' => $voucher->id,
            'date' => '2026-12-01',
            'voucher_no' => 'PUR-100',
            'party_id' => $party->id,
            'voucherItems' => [
                ['item_id' => $item->id, 'quantity' => 1, 'uom' => 'PCS', 'rate' => 10],
            ],
        ])
        ->assertRedirect(route('voucher.show', $voucher));

    $voucherEntry = VoucherEntry::firstOrFail();
    $this->assertDatabaseHas('voucher_items', [
        'voucher_entry_id' => $voucherEntry->id,
        'item_id' => $item->id,
        'quantity' => 1,
        'uom' => 'PCS',
        'rate' => 10,
    ]);

    $this->actingAs($user)
        ->put(route('voucherEntry.update', $voucherEntry), [
            'voucher_id' => $voucher->id,
            'date' => '2026-12-02',
            'voucher_no' => 'PUR-100',
            'party_id' => $party->id,
            'voucherItems' => [
                ['item_id' => $item->id, 'quantity' => 2, 'uom' => 'PCS', 'rate' => 12],
            ],
        ])
        ->assertRedirect(route('voucher.show', $voucher));

    $this->assertDatabaseCount('voucher_items', 1);
    $this->assertDatabaseHas('voucher_items', [
        'voucher_entry_id' => $voucherEntry->id,
        'item_id' => $item->id,
        'quantity' => 2,
        'uom' => 'PCS',
        'rate' => 12,
    ]);
});

test('voucher entry create shows validation errors and retains item lines after redirect', function () {
    $user = User::factory()->create();
    $partyGroup = PartyGroup::create(['name' => 'Suppliers', 'type' => 'Supplier']);
    $party = $partyGroup->party()->create(['name' => 'Example Supplier']);
    $voucher = Voucher::create(['name' => 'Purchase', 'type' => 'Inbound']);
    $uom = Uom::create(['name' => 'PCS', 'description' => 'Pieces']);
    $group = Group::create(['name' => 'General', 'description' => 'General items']);
    $category = Category::create(['name' => 'General']);
    $godown = Godown::create(['name' => 'Main', 'description' => 'Main storage']);
    $item = $user->item()->create([
        'code' => 'VOUCHER-ITEM',
        'name' => 'Test item',
        'uom_id' => $uom->id,
        'group_id' => $group->id,
        'category_id' => $category->id,
        'godown_id' => $godown->id,
        'status' => true,
    ]);
    $formUrl = route('addVoucherEntry', ['voucher' => $voucher->id]);

    $this->actingAs($user)
        ->from($formUrl)
        ->post(route('voucherEntry.store'), [
            'voucher_id' => $voucher->id,
            'date' => '2026-12-01',
            'voucher_no' => 'PUR-101',
            'party_id' => $party->id,
            'voucherItems' => [
                ['item_id' => $item->id, 'quantity' => 2, 'uom' => 'PCS', 'rate' => ''],
            ],
        ])
        ->assertRedirect($formUrl)
        ->assertSessionHasErrors(['voucherItems.0.rate']);

    $this->get($formUrl)
        ->assertOk()
        ->assertSee('Could not save the voucher entry')
        ->assertSee('name="voucher_no" value="PUR-101"', false)
        ->assertSee('name="voucherItems[0][quantity]" value="2"', false);
});
