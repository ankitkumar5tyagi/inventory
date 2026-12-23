<?php

namespace App\Http\Controllers;

use App\Models\Bom;
use App\Models\BomItem;
use App\Models\Category;
use App\Models\Godown;
use App\Models\Group;
use App\Models\Item;
use App\Models\Party;
use App\Models\PartyGroup;
use App\Models\Project;
use App\Models\ProjectGroup;
use App\Models\Uom;
use App\Models\User;
use App\Models\Voucher;
use App\Models\VoucherEntry;
use App\Models\VoucherItem;
use App\Services\RecordDeletionService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BulkDeleteController extends Controller
{
    private const ENTITIES = [
        'category' => [Category::class, 'categories', 'category.index'],
        'group' => [Group::class, 'groups', 'group.index'],
        'godown' => [Godown::class, 'godowns', 'godown.index'],
        'party' => [Party::class, 'parties', 'party.index'],
        'item' => [Item::class, 'items', 'item.index'],
        'uom' => [Uom::class, 'uoms', 'uom.index'],
        'voucherItem' => [VoucherItem::class, 'voucher_items', 'voucherItem.index'],
        'voucher' => [Voucher::class, 'vouchers', 'voucher.index'],
        'voucherEntry' => [VoucherEntry::class, 'voucher_entries', 'voucherEntry.index'],
        'partyGroup' => [PartyGroup::class, 'party_groups', 'partyGroup.index'],
        'bom' => [Bom::class, 'boms', 'bom.index'],
        'bomItem' => [BomItem::class, 'bom_items', 'bomItem.index'],
        'project' => [Project::class, 'projects', 'project.index'],
        'projectGroup' => [ProjectGroup::class, 'project_groups', 'projectGroup.index'],
        'user' => [User::class, null, 'users.index'],
    ];

    public function destroy(Request $request, string $entity, RecordDeletionService $deletion)
    {
        abort_unless(isset(self::ENTITIES[$entity]), 404);

        [$modelClass, $permission, $redirectRoute] = self::ENTITIES[$entity];
        $user = $request->user();

        if ($entity === 'user') {
            abort_unless($user->is_admin, 403);
        } else {
            abort_unless($user->canAccess("{$permission}.delete"), 403);
        }

        $table = (new $modelClass)->getTable();
        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['required', 'integer', 'distinct', Rule::exists($table, 'id')],
        ]);

        $deleted = 0;
        $skipped = 0;

        foreach ($validated['ids'] as $id) {
            if ($entity === 'user' && (int) $id === (int) $user->id) {
                $skipped++;
                continue;
            }

            $record = $modelClass::query()->findOrFail($id);
            if ($deletion->delete($record)) {
                $deleted++;
            } else {
                $skipped++;
            }
        }

        $message = "{$deleted} selected record(s) deleted.";
        if ($skipped > 0) {
            $message .= " {$skipped} skipped because they are referenced by other records or protected.";
        }

        return redirect()->route($redirectRoute)->with($skipped > 0 ? 'error' : 'success', $message);
    }
}
