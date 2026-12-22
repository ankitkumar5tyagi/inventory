<?php

use App\Models\Category;
use App\Models\Godown;
use App\Models\Group;
use App\Models\Uom;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('item and voucher item download links return csv exports', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('item.index'))
        ->assertOk()
        ->assertSee(route('items.export'), false);

    $this->actingAs($user)
        ->get(route('items.export'))
        ->assertOk()
        ->assertHeader('content-disposition', 'attachment; filename="items.csv"');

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
