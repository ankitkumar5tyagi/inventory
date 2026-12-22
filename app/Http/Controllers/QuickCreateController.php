<?php

namespace App\Http\Controllers;

use App\Models\Bom;
use App\Models\Category;
use App\Models\Godown;
use App\Models\Group;
use App\Models\Item;
use App\Models\Party;
use App\Models\PartyGroup;
use App\Models\ProjectGroup;
use App\Models\Uom;
use App\Models\Voucher;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/** Provides form metadata and save endpoints for inline record creation. */
class QuickCreateController extends Controller
{
    private const PARTY_TYPES = ['Customer', 'Supplier', 'Job Worker', 'Employee', 'Internal Department', 'Other'];

    public function config(Request $request, string $entity)
    {
        $permissions = config('access.quick_create');
        abort_unless(isset($permissions[$entity]), 404);
        abort_unless($request->user()->canAccess($permissions[$entity]), 403);

        $config = match ($entity) {
            'category' => $this->configFor('Category', route('category.store'), [
                $this->text('name', 'Name', true),
                $this->text('description', 'Description'),
            ]),
            'group' => $this->configFor('Group', route('group.store'), [
                $this->text('name', 'Name', true),
                $this->text('description', 'Description', true),
            ]),
            'uom' => $this->configFor('Unit of Measure', route('uom.store'), [
                $this->text('name', 'Name', true),
                $this->text('description', 'Description', true),
            ]),
            'godown' => $this->configFor('Godown', route('godown.store'), [
                $this->text('name', 'Name', true),
                $this->text('description', 'Description', true),
            ]),
            'party_group' => $this->partyGroupConfig($request->query('default_type')),
            'party', 'customer', 'supplier' => $this->partyConfig($entity),
            'bom' => $this->configFor('BOM', route('bom.store'), [
                $this->text('bom_number', 'BOM Number', true),
                $this->text('fg_name', 'FG Name', true),
                $this->text('fg_model', 'FG Model'),
                ['name' => 'description', 'label' => 'Description', 'type' => 'textarea'],
            ]),
            'project_group' => $this->configFor('Project Group', route('projectGroup.store'), [
                $this->text('name', 'Name', true),
                ['name' => 'description', 'label' => 'Description', 'type' => 'textarea'],
            ]),
            'project' => $this->projectConfig(),
            'voucher' => $this->configFor('Voucher Type', route('voucher.store'), [
                $this->text('name', 'Name', true),
                $this->select('type', 'Voucher Type', ['Inbound', 'Outbound'], true),
            ]),
            'item' => $this->itemConfig(),
            'voucher_entry' => $this->voucherEntryConfig(),
            default => abort(404),
        };

        foreach ($config['fields'] as &$field) {
            if (! isset($field['quickCreate'])) {
                continue;
            }

            $permission = $permissions[$field['quickCreate']] ?? null;
            if (! $permission || ! $request->user()->canAccess($permission)) {
                unset($field['quickCreate'], $field['quickCreateDefaultType']);
            }
        }

        return response()->json($config);
    }

    private function partyGroupConfig(?string $defaultType): array
    {
        $fields = [$this->text('name', 'Name', true)];

        if (in_array($defaultType, self::PARTY_TYPES, true)) {
            $fields[] = [
                'name' => 'type',
                'label' => 'Party Type',
                'type' => 'hidden',
                'value' => $defaultType,
            ];
            $fields[] = [
                'name' => 'type_display',
                'label' => 'Party Type',
                'type' => 'static',
                'value' => $defaultType,
            ];
        } else {
            $fields[] = $this->select('type', 'Party Type', self::PARTY_TYPES, true);
        }

        return $this->configFor('Party Group', route('partyGroup.store'), $fields);
    }

    private function partyConfig(string $entity): array
    {
        $partyType = match ($entity) {
            'customer' => 'Customer',
            'supplier' => 'Supplier',
            default => null,
        };

        $partyGroups = PartyGroup::query()
            ->when($partyType, fn ($query) => $query->where('type', $partyType))
            ->orderBy('name')
            ->get()
            ->map(fn (PartyGroup $group) => [
                'value' => $group->id,
                'label' => "{$group->name} — {$group->type}",
            ])
            ->all();

        $groupField = $this->select('party_group_id', 'Party Group', $partyGroups, true);
        $groupField['quickCreate'] = 'party_group';
        $groupField['quickCreateDefaultType'] = $partyType;

        return $this->configFor(
            $partyType ? $partyType : 'Party',
            route('party.store'),
            [
                $groupField,
                $this->text('name', 'Name', true, 20),
                $this->text('email', 'Email', false, 255, 'email'),
                $this->text('phone', 'Phone', false, 10),
                $this->text('company', 'Company'),
                $this->text('address', 'Address'),
                $this->text('pan', 'PAN'),
                $this->text('gst', 'GST'),
                ['name' => 'status', 'label' => 'Active', 'type' => 'checkbox', 'default' => '1'],
            ]
        );
    }

    private function itemConfig(): array
    {
        $uomField = $this->select('uom_id', 'UOM', $this->options(Uom::query()->orderBy('name')->get()));
        $uomField['quickCreate'] = 'uom';

        $groupField = $this->select('group_id', 'Group', $this->options(Group::query()->orderBy('name')->get()));
        $groupField['quickCreate'] = 'group';

        $categoryField = $this->select('category_id', 'Category', $this->options(Category::query()->orderBy('name')->get()));
        $categoryField['quickCreate'] = 'category';

        $godownField = $this->select('godown_id', 'Godown', $this->options(Godown::query()->orderBy('name')->get()));
        $godownField['quickCreate'] = 'godown';

        return $this->configFor('Item', route('item.store'), [
            $this->text('code', 'Code', true, 255, 'text', strtolower(Str::random(8))),
            $this->text('name', 'Name', true),
            $uomField,
            $groupField,
            $categoryField,
            $godownField,
            ['name' => 'status', 'label' => 'Active', 'type' => 'checkbox', 'default' => '1'],
        ]);
    }

    private function projectConfig(): array
    {
        $customerField = $this->select(
            'customer_id',
            'Customer',
            Party::query()
                ->with('partyGroup')
                ->whereHas('partyGroup', fn ($query) => $query->where('type', 'Customer'))
                ->orderBy('name')
                ->get()
                ->map(fn (Party $party) => [
                    'value' => $party->id,
                    'label' => "{$party->name} — {$party->partyGroup->name}",
                ])
                ->all(),
            true
        );
        $customerField['quickCreate'] = 'customer';

        $bomField = $this->select(
            'bom_number',
            'BOM',
            Bom::query()
                ->orderBy('bom_number')
                ->get()
                ->map(fn (Bom $bom) => [
                    'value' => $bom->bom_number,
                    'label' => "{$bom->bom_number} — {$bom->fg_name}",
                ])
                ->all(),
            true
        );
        $bomField['quickCreate'] = 'bom';

        $projectGroupField = $this->select(
            'project_group_id',
            'Project Group',
            ProjectGroup::query()
                ->orderBy('name')
                ->get()
                ->map(fn (ProjectGroup $group) => ['value' => $group->id, 'label' => $group->name])
                ->all(),
            true
        );
        $projectGroupField['quickCreate'] = 'project_group';

        return $this->configFor('Project', route('project.store'), [
            $this->text('project_number', 'Project Number', true, 64),
            $customerField,
            $bomField,
            $projectGroupField,
            $this->text('order_qty', 'Order Qty', true, null, 'number', null, ['min' => '0.01', 'step' => '0.01']),
            $this->text('start_date', 'Start Date', false, null, 'date'),
            $this->text('closed_date', 'Closed Date', false, null, 'date'),
            $this->select('status', 'Status', ['Not Started', 'Running', 'Closed', 'Hold', 'Cancelled'], true),
        ]);
    }

    private function voucherEntryConfig(): array
    {
        $voucherField = $this->select(
            'voucher_id',
            'Voucher Type',
            Voucher::query()->orderBy('name')->get()
                ->map(fn (Voucher $voucher) => ['value' => $voucher->id, 'label' => $voucher->name])
                ->all(),
            true
        );
        $voucherField['quickCreate'] = 'voucher';

        $partyField = $this->select(
            'party_id',
            'Party',
            $this->options(Party::query()->with('partyGroup')->orderBy('name')->get()),
            true
        );
        $partyField['quickCreate'] = 'party';

        $items = Item::with('uom')->orderBy('name')->get();
        $itemField = $this->select(
            'voucherItems[0][item_id]',
            'Item',
            $items->map(fn (Item $item) => [
                'value' => $item->id,
                'label' => "{$item->code} — {$item->name}",
                'uom' => $item->uom->name,
            ])->all(),
            true
        );
        $itemField['quickCreate'] = 'item';
        $itemField['syncUomTo'] = 'voucherItems[0][uom]';

        return $this->configFor('Voucher Entry', route('voucherEntry.store'), [
            $voucherField,
            $this->text('date', 'Date', true, null, 'date'),
            $this->text('voucher_no', 'Voucher Number', true),
            $partyField,
            $this->text('note', 'Note'),
            $itemField,
            $this->text('voucherItems[0][quantity]', 'Quantity', true, null, 'number', null, ['min' => '0.01', 'step' => '0.01']),
            $this->text('voucherItems[0][uom]', 'UOM', true),
            $this->text('voucherItems[0][rate]', 'Rate', true, null, 'number', null, ['min' => '0', 'step' => '0.01']),
        ]);
    }

    private function configFor(string $title, string $storeUrl, array $fields): array
    {
        return [
            'title' => $title,
            'storeUrl' => $storeUrl,
            'fields' => $fields,
        ];
    }

    private function text(string $name, string $label, bool $required = false, ?int $maxLength = null, string $type = 'text', ?string $default = null, array $attributes = []): array
    {
        return array_filter([
            'name' => $name,
            'label' => $label,
            'type' => $type,
            'required' => $required,
            'maxLength' => $maxLength,
            'default' => $default,
        ] + $attributes, fn ($value) => $value !== null);
    }

    private function select(string $name, string $label, array $options, bool $required = false): array
    {
        $options = array_map(
            fn ($option) => is_array($option)
                ? $option
                : ['value' => $option, 'label' => $option],
            $options
        );

        return [
            'name' => $name,
            'label' => $label,
            'type' => 'select',
            'required' => $required,
            'options' => $options,
        ];
    }

    private function options($records): array
    {
        return $records->map(function ($record) {
            $label = $record->name;
            if ($record instanceof Item) {
                $label = "{$record->code} — {$record->name}";
            } elseif ($record instanceof Party) {
                $label = "{$record->name} — {$record->partyGroup->name}";
            }

            return ['value' => $record->id, 'label' => $label];
        })->all();
    }
}
