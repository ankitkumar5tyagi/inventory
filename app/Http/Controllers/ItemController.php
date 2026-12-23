<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Godown;
use App\Models\Group;
use App\Models\Item;
use App\Models\Party;
use App\Models\PartyGroup;
use App\Models\Uom;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

/** Manages inventory items, their details, and the item CSV export. */
class ItemController extends Controller
{
    public function generateItemCode()
    {
        do {
            $code = strtolower(Str::random(8)); // Generates random 8-char alphanumeric
        } while (Item::where('code', $code)->exists());

        return $code;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'group_id' => ['nullable', 'integer', 'exists:groups,id'],
            'godown_id' => ['nullable', 'integer', 'exists:godowns,id'],
            'status' => ['nullable', 'in:active,inactive'],
        ]);

        $itemsQuery = Item::with(['category', 'uom', 'group', 'godown', 'mainSupplier']);

        if (filled($filters['search'] ?? null)) {
            $search = trim($filters['search']);
            $itemsQuery->where(function ($query) use ($search) {
                $query->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        foreach (['category_id', 'group_id', 'godown_id'] as $filter) {
            if (filled($filters[$filter] ?? null)) {
                $itemsQuery->where($filter, $filters[$filter]);
            }
        }

        if (filled($filters['status'] ?? null)) {
            $itemsQuery->where('status', $filters['status'] === 'active');
        }

        $items = $itemsQuery->get();
        $categories = Category::orderBy('name')->get();
        $groups = Group::orderBy('name')->get();
        $godowns = Godown::orderBy('name')->get();

        return view('item.index', compact('items', 'categories', 'groups', 'godowns', 'filters'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $generatedCode = $this->generateItemCode();
        $categories = Category::all();
        $godowns = Godown::all();
        $groups = Group::all();
        $uoms = Uom::all();
        $mainSuppliers = Party::with('partyGroup')
            ->whereHas('partyGroup', fn ($query) => $query->where('type', 'Supplier'))
            ->orderBy('name')
            ->get();

        return view('item.create', compact('godowns', 'groups', 'categories', 'uoms', 'mainSuppliers') + ['code' => $generatedCode]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $field = $request->validate([
            'code' => ['required', 'string', Rule::unique('items', 'code')],
            'name' => 'required|string',
            'uom_id' => 'required|integer|exists:uoms,id',
            'description' => 'nullable',
            'group_id' => 'required|integer|exists:groups,id',
            'category_id' => 'required|integer|exists:categories,id',
            'opening' => 'nullable|numeric',
            'purchase_price' => 'nullable|numeric',
            'minimum_level' => 'nullable|numeric',
            'sales_price' => 'nullable|numeric',
            'physical_stock_verified_on' => 'nullable|date',
            'gst_rate' => 'nullable|numeric|min:0|max:100',
            'hsn_number' => 'nullable|string|max:20',
            'main_supplier_id' => [
                'nullable',
                'integer',
                Rule::exists('parties', 'id')->where(fn ($query) => $query->whereIn(
                    'party_group_id',
                    PartyGroup::where('type', 'Supplier')->select('id')
                )),
            ],
            'godown_id' => 'required|exists:godowns,id',
            'location' => 'nullable',
            'status' => 'required|boolean',
        ]);
        $user = Auth::user();
        $item = $user->item()->create($field);

        if ($request->expectsJson()) {
            return response()->json([
                'value' => $item->id,
                'label' => "{$item->code} — {$item->name}",
                'uom' => $item->uom->name,
            ], 201);
        }

        return redirect()->route('item.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Item $item)
    {
        $item->load([
            'category',
            'uom',
            'group',
            'godown',
            'mainSupplier',
            'user',
            'bomItems.bom',
            'voucherItem.voucherEntry.voucher',
            'voucherItem.voucherEntry.party',
        ]);

        $inbound = $item->voucherItem()
            ->whereHas('voucherEntry.voucher', fn ($q) => $q->where('type', 'Inbound'))
            ->sum('quantity');

        $outbound = $item->voucherItem()
            ->whereHas('voucherEntry.voucher', fn ($q) => $q->where('type', 'Outbound'))
            ->sum('quantity');

        $availableQty = $inbound - $outbound + $item->opening;

        return view('item.show', compact('item', 'availableQty'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Item $item)
    {
        $parties = Party::all();
        $categories = Category::all();
        $godowns = Godown::All();
        $uoms = Uom::all();
        $groups = Group::all();
        $mainSuppliers = Party::with('partyGroup')
            ->whereHas('partyGroup', fn ($query) => $query->where('type', 'Supplier'))
            ->orderBy('name')
            ->get();

        return view('item.edit', compact('item', 'parties', 'categories', 'uoms', 'godowns', 'groups', 'mainSuppliers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Item $item)
    {
        $field = $request->validate([
            'code' => ['required', 'string', Rule::unique('items', 'code')->ignore($item->id)],
            'name' => 'required|string',
            'uom_id' => 'required|integer|exists:uoms,id',
            'description' => 'nullable',
            'group_id' => 'required|integer|exists:groups,id',
            'category_id' => 'required|integer|exists:categories,id',
            'opening' => 'nullable|numeric',
            'purchase_price' => 'nullable|numeric',
            'minimum_level' => 'nullable|numeric',
            'sales_price' => 'nullable|numeric',
            'physical_stock_verified_on' => 'nullable|date',
            'gst_rate' => 'nullable|numeric|min:0|max:100',
            'hsn_number' => 'nullable|string|max:20',
            'main_supplier_id' => [
                'nullable',
                'integer',
                Rule::exists('parties', 'id')->where(fn ($query) => $query->whereIn(
                    'party_group_id',
                    PartyGroup::where('type', 'Supplier')->select('id')
                )),
            ],
            'godown_id' => 'required|exists:godowns,id',
            'location' => 'nullable',
            'status' => 'required|boolean',
        ]);
        $item->update($field);

        return redirect()->route('item.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Item $item)
    {
        if (! $this->deleteUnlessReferenced($item)) {
            return back()->with('error', 'This item is in use and cannot be deleted.');
        }

        return redirect()->route('item.index')->with('success', 'Item deleted successfully.');
    }

    public function export(): StreamedResponse
    {
        $items = Item::with(['category', 'uom', 'group', 'godown', 'mainSupplier', 'user'])->get();

        return response()->stream(function () use ($items) {
            $file = fopen('php://output', 'w');
            fputcsv($file, [
                'ID',
                'Code',
                'Name',
                'UOM ID',
                'UOM',
                'Description',
                'Group ID',
                'Group',
                'Category ID',
                'Category',
                'Created By User ID',
                'Created By',
                'Opening Stock',
                'Purchase Price',
                'Minimum Level',
                'Godown ID',
                'Godown',
                'Location',
                'Status',
                'Sales Price',
                'Physical Stock Verified On',
                'GST Rate',
                'HSN Number',
                'Main Supplier ID',
                'Main Supplier',
                'Created At',
                'Updated At',
            ]);

            foreach ($items as $item) {
                fputcsv($file, [
                    $item->id,
                    $item->code,
                    $item->name,
                    $item->uom_id,
                    $item->uom?->name,
                    $item->description,
                    $item->group_id,
                    $item->group?->name,
                    $item->category_id,
                    $item->category?->name,
                    $item->user_id,
                    $item->user?->name,
                    $item->opening,
                    $item->purchase_price,
                    $item->minimum_level,
                    $item->godown_id,
                    $item->godown?->name,
                    $item->location,
                    $item->status ? 'Active' : 'Inactive',
                    $item->sales_price,
                    $item->physical_stock_verified_on?->format('Y-m-d'),
                    $item->gst_rate,
                    $item->hsn_number,
                    $item->main_supplier_id,
                    $item->mainSupplier?->name,
                    $item->created_at?->toDateTimeString(),
                    $item->updated_at?->toDateTimeString(),
                ]);
            }

            fclose($file);
        }, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="items.csv"',
        ]);
    }
}
