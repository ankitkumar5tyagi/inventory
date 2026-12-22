<?php

use App\Models\Category;
use App\Models\Godown;
use App\Models\Group;
use App\Models\PartyGroup;
use App\Models\Uom;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('item and voucher item download links return csv exports', function () {
    $user = User::factory()->create();
    $uom = Uom::create(['name' => 'PCS', 'description' => 'Pieces']);
    $group = Group::create(['name' => 'Download Group', 'description' => 'For export test']);
    $category = Category::create(['name' => 'Download Category']);
    $godown = Godown::create(['name' => 'Download Godown', 'description' => 'For export test']);
    $supplierGroup = PartyGroup::create(['name' => 'Download Suppliers', 'type' => 'Supplier']);
    $supplier = $supplierGroup->party()->create(['name' => 'Download Supplier']);
    $item = $user->item()->create([
        'code' => 'DOWNLOAD-001',
        'name' => 'Download Item',
        'uom_id' => $uom->id,
        'description' => 'Full item export',
        'group_id' => $group->id,
        'category_id' => $category->id,
        'godown_id' => $godown->id,
        'opening' => 12,
        'purchase_price' => 8.5,
        'minimum_level' => 2,
        'sales_price' => 10,
        'physical_stock_verified_on' => '2026-12-01',
        'gst_rate' => 18,
        'hsn_number' => '123456',
        'main_supplier_id' => $supplier->id,
        'location' => 'Rack A',
        'status' => true,
    ]);
    for ($index = 1; $index <= 50; $index++) {
        $user->item()->create([
            'code' => sprintf('ALL-ROWS-%03d', $index),
            'name' => "Download Item {$index}",
            'uom_id' => $uom->id,
            'group_id' => $group->id,
            'category_id' => $category->id,
            'godown_id' => $godown->id,
            'status' => true,
        ]);
    }

    $this->actingAs($user)
        ->get(route('item.index'))
        ->assertOk()
        ->assertSee(route('items.export'), false);

    $itemExport = $this->actingAs($user)
        ->get(route('items.export'))
        ->assertOk()
        ->assertHeader('content-disposition', 'attachment; filename="items.csv"');
    $itemCsv = $itemExport->streamedContent();
    $itemHeader = str_getcsv(strtok($itemCsv, "\r\n"));
    expect($itemHeader)->toContain(
        'ID',
        'UOM ID',
        'Group ID',
        'Category ID',
        'Created By User ID',
        'Godown ID',
        'Physical Stock Verified On',
        'Main Supplier ID',
        'Created At',
        'Updated At',
    );
    expect($itemCsv)
        ->toContain('DOWNLOAD-001')
        ->toContain('Full item export')
        ->toContain('Download Supplier')
        ->toContain('123456');
    expect(count(preg_split('/\r\n|\n|\r/', trim($itemCsv))))->toBe(52);

    $this->actingAs($user)
        ->get(route('voucherItem.index'))
        ->assertOk()
        ->assertSee(route('voucherItems.export'), false);

    $this->actingAs($user)
        ->get(route('voucherItems.export'))
        ->assertOk()
        ->assertHeader('content-disposition', 'attachment; filename="voucher-items.csv"');
});

test('item edit preserves inactive status', function () {
    $user = User::factory()->create();
    $uom = Uom::create(['name' => 'PCS', 'description' => 'Pieces']);
    $group = Group::create(['name' => 'General', 'description' => 'General items']);
    $category = Category::create(['name' => 'General']);
    $godown = Godown::create(['name' => 'Main', 'description' => 'Main storage']);

    $item = $user->item()->create([
        'code' => 'STATUS-TEST',
        'name' => 'Status Test',
        'uom_id' => $uom->id,
        'group_id' => $group->id,
        'category_id' => $category->id,
        'godown_id' => $godown->id,
        'status' => false,
    ]);

    $this->actingAs($user)
        ->get(route('item.edit', $item))
        ->assertOk()
        ->assertDontSee('id="statusbox" name="status" value="1" checked', false);
});
