<?php

use App\Models\User;
use App\Models\Voucher;
use App\Models\PartyGroup;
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
        ->assertSee('href="'.route('voucherEntry.index').'"', false);
});
