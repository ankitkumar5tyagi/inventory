<?php

use App\Models\Category;
use App\Models\Godown;
use App\Models\Group;
use App\Models\PartyGroup;
use App\Models\Uom;
use App\Models\User;
use App\Models\Voucher;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('inventory daybook lists movements chronologically with item running balances', function () {
    $admin = User::factory()->create();
    $partyGroup = PartyGroup::create(['name' => 'Suppliers', 'type' => 'Supplier']);
    $party = $partyGroup->party()->create(['name' => 'Daybook Supplier']);
    $inbound = Voucher::create(['name' => 'Purchase', 'type' => 'Inbound']);
    $outbound = Voucher::create(['name' => 'Issue', 'type' => 'Outbound']);
    $uom = Uom::create(['name' => 'PCS', 'description' => 'Pieces']);
    $group = Group::create(['name' => 'Daybook Group', 'description' => 'For daybook test']);
    $category = Category::create(['name' => 'Daybook Category']);
    $godown = Godown::create(['name' => 'Daybook Godown', 'description' => 'For daybook test']);
    $item = $admin->item()->create([
        'code' => 'DAYBOOK-001',
        'name' => 'Daybook Item',
        'uom_id' => $uom->id,
        'group_id' => $group->id,
        'category_id' => $category->id,
        'godown_id' => $godown->id,
        'opening' => 10,
        'status' => true,
    ]);

    $purchaseEntry = $admin->voucherEntry()->create([
        'voucher_id' => $inbound->id,
        'date' => '2026-12-01',
        'voucher_no' => 'PUR-DAY-001',
        'party_id' => $party->id,
    ]);
    $purchaseEntry->voucherItem()->create([
        'item_id' => $item->id,
        'quantity' => 5,
        'uom' => 'PCS',
        'rate' => 20,
    ]);

    $issueEntry = $admin->voucherEntry()->create([
        'voucher_id' => $outbound->id,
        'date' => '2026-12-02',
        'voucher_no' => 'ISS-DAY-001',
        'party_id' => $party->id,
    ]);
    $issueEntry->voucherItem()->create([
        'item_id' => $item->id,
        'quantity' => 2,
        'uom' => 'PCS',
        'rate' => 20,
    ]);
    for ($index = 1; $index <= 50; $index++) {
        $issueEntry->voucherItem()->create([
            'item_id' => $item->id,
            'quantity' => 1,
            'uom' => 'PCS',
            'rate' => 20,
        ]);
    }

    $this->actingAs($admin)
        ->get(route('inventoryDaybook.index'))
        ->assertOk()
        ->assertSee('Inventory Daybook')
        ->assertSee(route('inventoryDaybook.export'), false)
        ->assertSee('DAYBOOK-001')
        ->assertSee('Daybook Supplier')
        ->assertSeeInOrder(['PUR-DAY-001', '15.00', 'ISS-DAY-001', '13.00']);

    $filters = [
        'search' => 'ISS-DAY-001',
        'date_from' => '2026-12-02',
        'date_to' => '2026-12-02',
        'direction' => 'Outbound',
        'item_id' => $item->id,
        'party_id' => $party->id,
    ];
    $this->actingAs($admin)
        ->get(route('inventoryDaybook.index', $filters))
        ->assertOk()
        ->assertSee('51 item movements')
        ->assertSee('ISS-DAY-001')
        ->assertDontSee('PUR-DAY-001');
    $this->actingAs($admin)
        ->get(route('inventoryDaybook.index', ['search' => 'NO-MATCH']))
        ->assertOk()
        ->assertSee('No movements match the selected filters.');

    $daybookExport = $this->actingAs($admin)
        ->get(route('inventoryDaybook.export'))
        ->assertOk()
        ->assertHeader('content-disposition', 'attachment; filename="inventory-daybook.csv"');
    $daybookCsv = $daybookExport->streamedContent();
    $daybookLines = preg_split('/\r\n|\n|\r/', trim($daybookCsv));
    expect(str_getcsv($daybookLines[0]))->toBe([
        'Date',
        'Direction',
        'Voucher No.',
        'Party',
        'Item',
        'In Qty',
        'Out Qty',
        'Balance',
        'Received By',
    ]);
    expect(count($daybookLines))->toBe(53);
    expect($daybookCsv)
        ->toContain('PUR-DAY-001')
        ->toContain('ISS-DAY-001')
        ->toContain('Daybook Supplier')
        ->toContain('DAYBOOK-001')
        ->toContain('15.00 PCS')
        ->toContain('13.00 PCS');

    $filteredExport = $this->actingAs($admin)
        ->get(route('inventoryDaybook.export', $filters))
        ->assertOk();
    $filteredCsv = $filteredExport->streamedContent();
    $filteredLines = preg_split('/\r\n|\n|\r/', trim($filteredCsv));
    expect(count($filteredLines))->toBe(52)
        ->and($filteredCsv)->toContain('ISS-DAY-001')
        ->toContain('13.00 PCS')
        ->not->toContain('PUR-DAY-001');

    $limitedUser = User::factory()->create([
        'is_admin' => false,
        'permissions' => ['voucher_items.view'],
    ]);

    $this->actingAs($limitedUser)
        ->get(route('inventoryDaybook.index'))
        ->assertOk()
        ->assertDontSee(route('inventoryDaybook.export'), false)
        ->assertDontSee('DAYBOOK-001')
        ->assertDontSee('Daybook Supplier');
    $this->actingAs($limitedUser)->get(route('inventoryDaybook.export'))->assertForbidden();

    $noAccessUser = User::factory()->create([
        'is_admin' => false,
        'permissions' => [],
    ]);
    $this->actingAs($noAccessUser)->get(route('inventoryDaybook.index'))->assertForbidden();
});
