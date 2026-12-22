<?php

use App\Models\Category;
use App\Models\Godown;
use App\Models\Group;
use App\Models\PartyGroup;
use App\Models\Uom;
use App\Models\User;
use App\Models\Voucher;
use App\Models\VoucherItem;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('compact item and voucher item rows open complete detail pages', function () {
    $user = User::factory()->create();
    $uom = Uom::create(['name' => 'Each', 'description' => 'Individual units']);
    $group = Group::create(['name' => 'Hardware', 'description' => 'Hardware items']);
    $category = Category::create(['name' => 'Fasteners']);
    $godown = Godown::create(['name' => 'Main', 'description' => 'Main storage']);
    $item = $user->item()->create([
        'code' => 'ITEM-DETAIL',
        'name' => 'Detail Item',
        'description' => 'Complete item description',
        'uom_id' => $uom->id,
        'group_id' => $group->id,
        'category_id' => $category->id,
        'godown_id' => $godown->id,
        'opening' => 8,
        'purchase_price' => 10,
        'minimum_level' => 2,
        'location' => 'Rack A',
        'status' => true,
    ]);

    $partyGroup = PartyGroup::create(['name' => 'Customers', 'type' => 'Customer']);
    $party = $partyGroup->party()->create(['name' => 'Detail Customer']);
    $supplierGroup = PartyGroup::create(['name' => 'Suppliers', 'type' => 'Supplier']);
    $supplier = $supplierGroup->party()->create(['name' => 'Detail Supplier']);
    $item->update(['main_supplier_id' => $supplier->id]);
    $voucher = Voucher::create(['name' => 'Purchase', 'type' => 'Inbound']);
    $entry = $user->voucherEntry()->create([
        'voucher_id' => $voucher->id,
        'date' => '2026-12-10',
        'voucher_no' => 'PUR-DETAIL',
        'party_id' => $party->id,
        'note' => 'Entry note',
    ]);
    $voucherItem = VoucherItem::create([
        'voucher_entry_id' => $entry->id,
        'item_id' => $item->id,
        'quantity' => 3,
        'uom' => 'Each',
        'rate' => 12.5,
    ]);

    $this->actingAs($user)
        ->get(route('item.index'))
        ->assertOk()
        ->assertSee("window.location='".route('item.show', $item)."'", false)
        ->assertDontSee('Minimum Stock Level');

    $this->get(route('item.show', $item))
        ->assertOk()
        ->assertSee('Complete item description')
        ->assertSee('Opening Quantity')
        ->assertSee('Rack A')
        ->assertSee(route('category.show', $category))
        ->assertSee(route('uom.show', $uom))
        ->assertSee(route('group.show', $group))
        ->assertSee(route('godown.show', $godown))
        ->assertSee(route('party.show', $supplier));

    $this->get(route('voucherItem.index'))
        ->assertOk()
        ->assertSee("window.location='".route('voucherItem.show', $voucherItem)."'", false)
        ->assertDontSee('<th>UOM</th>', false);

    $this->get(route('voucherItem.show', $voucherItem))
        ->assertOk()
        ->assertSee('PUR-DETAIL')
        ->assertSee('Detail Customer')
        ->assertSee('Line Total')
        ->assertSee('37.50');
});
