<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Party;
use App\Models\User;
use App\Models\VoucherEntry;
use App\Models\VoucherItem;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

/** Manages voucher item lines and their CSV export. */
class VoucherItemController extends Controller
{
    public function daybook(Request $request)
    {
        $filters = $this->daybookFilters($request);
        $canViewItems = $request->user()->canAccess('items.view');
        $canViewParties = $request->user()->canAccess('parties.view');
        $voucherItems = $this->daybookQuery($filters, $canViewItems)->paginate(50)->withQueryString();
        $items = $canViewItems ? Item::orderBy('code')->get(['id', 'code', 'name']) : collect();
        $parties = $canViewParties ? Party::orderBy('name')->get(['id', 'name']) : collect();

        return view('inventory-daybook.index', compact(
            'voucherItems',
            'filters',
            'items',
            'parties',
            'canViewItems',
            'canViewParties',
        ));
    }

    public function exportDaybook(Request $request): StreamedResponse
    {
        $filters = $this->daybookFilters($request);
        $voucherItems = $this->daybookQuery(
            $filters,
            $request->user()->canAccess('items.view'),
        )->get();

        return response()->stream(function () use ($voucherItems) {
            $file = fopen('php://output', 'w');
            fputcsv($file, [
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

            foreach ($voucherItems as $voucherItem) {
                $entry = $voucherItem->voucherEntry;
                $isInbound = $entry->voucher->type === 'Inbound';
                $quantity = number_format((float) $voucherItem->quantity, 2).' '.$voucherItem->uom;

                fputcsv($file, [
                    \Illuminate\Support\Carbon::parse($entry->date)->format('d M Y'),
                    $entry->voucher->type,
                    $entry->voucher_no,
                    $entry->party?->name ?? '—',
                    trim(($voucherItem->item?->code ?? '').' — '.($voucherItem->item?->name ?? '')),
                    $isInbound ? $quantity : '—',
                    $isInbound ? '—' : $quantity,
                    number_format((float) $voucherItem->running_balance, 2).' '.$voucherItem->uom,
                    $voucherItem->receivedBy?->name ?? '—',
                ]);
            }

            fclose($file);
        }, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="inventory-daybook.csv"',
        ]);
    }

    private function daybookFilters(Request $request): array
    {
        return $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
            'direction' => ['nullable', 'in:Inbound,Outbound'],
            'item_id' => ['nullable', 'integer', 'exists:items,id'],
            'party_id' => ['nullable', 'integer', 'exists:parties,id'],
        ]);
    }

    private function daybookQuery(array $filters, bool $searchItems): Builder
    {
        $calculatedRows = VoucherItem::query()
            ->select('voucher_items.*')
            ->selectRaw(
                'voucher_entries.date as daybook_date, voucher_entries.voucher_no as daybook_voucher_no, voucher_entries.party_id as daybook_party_id, voucher_entries.id as daybook_entry_id, vouchers.type as daybook_direction, items.code as daybook_item_code, items.name as daybook_item_name'
            )
            ->selectRaw(
                "items.opening + SUM(CASE WHEN vouchers.type = 'Inbound' THEN voucher_items.quantity ELSE -voucher_items.quantity END) OVER (PARTITION BY voucher_items.item_id ORDER BY voucher_entries.date, voucher_entries.id, voucher_items.id ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW) AS running_balance"
            )
            ->join('items', 'items.id', '=', 'voucher_items.item_id')
            ->join('voucher_entries', 'voucher_entries.id', '=', 'voucher_items.voucher_entry_id')
            ->join('vouchers', 'vouchers.id', '=', 'voucher_entries.voucher_id');

        $query = VoucherItem::query()
            ->fromSub($calculatedRows->getQuery(), 'daybook_rows')
            ->select('daybook_rows.*')
            ->with([
                'item',
                'voucherEntry.voucher',
                'voucherEntry.party',
                'voucherEntry.authorizedBy',
                'voucherEntry.project',
                'receivedBy',
            ]);

        if (filled($filters['search'] ?? null)) {
            $search = trim($filters['search']);
            $query->where(function ($searchQuery) use ($search, $searchItems) {
                $searchQuery->where('daybook_rows.daybook_voucher_no', 'like', "%{$search}%");
                if ($searchItems) {
                    $searchQuery->orWhere('daybook_rows.daybook_item_code', 'like', "%{$search}%")
                        ->orWhere('daybook_rows.daybook_item_name', 'like', "%{$search}%");
                }
            });
        }

        if (filled($filters['date_from'] ?? null)) {
            $query->whereDate('daybook_rows.daybook_date', '>=', $filters['date_from']);
        }
        if (filled($filters['date_to'] ?? null)) {
            $query->whereDate('daybook_rows.daybook_date', '<=', $filters['date_to']);
        }
        if (filled($filters['direction'] ?? null)) {
            $query->where('daybook_rows.daybook_direction', $filters['direction']);
        }
        if (filled($filters['item_id'] ?? null)) {
            $query->where('daybook_rows.item_id', $filters['item_id']);
        }
        if (filled($filters['party_id'] ?? null)) {
            $query->where('daybook_rows.daybook_party_id', $filters['party_id']);
        }

        return $query
            ->orderBy('daybook_rows.daybook_date')
            ->orderBy('daybook_rows.daybook_entry_id')
            ->orderBy('daybook_rows.id');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $voucherItems = VoucherItem::with([
            'item',
            'voucherEntry.voucher',
            'voucherEntry.party',
            'receivedBy',
        ])->get();

        return view('voucherItem.index', compact('voucherItems'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $items = Item::with('uom')->orderBy('name')->get();
        $voucherEntries = VoucherEntry::query()
            ->with('voucher')
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->get();
        $users = User::orderBy('name')->get();
        $selectedVoucherEntry = $request->filled('voucher_entry_id')
            ? $voucherEntries->firstWhere('id', $request->query('voucher_entry_id'))
            : null;

        if ($request->filled('voucher_entry_id') && ! $selectedVoucherEntry) {
            abort(404);
        }

        return view('voucherItem.create', compact('items', 'voucherEntries', 'users', 'selectedVoucherEntry'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $fields = $request->validate([
            'voucher_entry_id' => 'required|exists:voucher_entries,id',
            'item_id' => 'required|exists:items,id',
            'quantity' => 'required|numeric|min:0.01',
            'uom' => 'required|string',
            'rate' => 'required|numeric|min:0',
            'received_by_user_id' => 'nullable|exists:users,id',
        ]);
        VoucherItem::create($fields);

        return redirect()->route('voucherItem.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(VoucherItem $voucherItem)
    {
        $voucherItem->load([
            'item',
            'voucherEntry.voucher',
            'voucherEntry.party',
            'receivedBy',
        ]);

        return view('voucherItem.show', compact('voucherItem'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(VoucherItem $voucherItem)
    {
        $items = Item::with('uom')->orderBy('name')->get();
        $voucherEntries = VoucherEntry::query()
            ->with('voucher')
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->get();
        $users = User::orderBy('name')->get();

        $voucherItem->load('voucherEntry.voucher');

        return view('voucherItem.edit', compact('voucherItem', 'voucherEntries', 'items', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, VoucherItem $voucherItem)
    {
        $fields = $request->validate([
            'voucher_entry_id' => 'required|exists:voucher_entries,id',
            'item_id' => 'required|exists:items,id',
            'quantity' => 'required|numeric|min:0.01',
            'uom' => 'required|string',
            'rate' => 'required|numeric|min:0',
            'received_by_user_id' => 'nullable|exists:users,id',
        ]);
        $voucherItem->update($fields);

        return redirect()->route('voucherItem.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(VoucherItem $voucherItem)
    {
        $voucherEntryId = $voucherItem->voucher_entry_id;
        if (! $this->deleteUnlessReferenced($voucherItem)) {
            return back()->with('error', 'This voucher item is in use and cannot be deleted.');
        }

        return redirect()->route('voucherEntry.show', $voucherEntryId)
            ->with('success', 'Voucher item deleted successfully.');
    }

    public function export(): StreamedResponse
    {
        $voucherItems = VoucherItem::with(['item', 'voucherEntry', 'receivedBy'])->get();

        return response()->stream(function () use ($voucherItems) {
            $file = fopen('php://output', 'w');
            $headers = [
                'Voucher No',
                'Item Code',
                'Item Name',
                'Quantity',
                'UOM',
                'Rate',
                'Received By',
            ];
            fputcsv($file, $headers);

            foreach ($voucherItems as $voucherItem) {
                $row = [
                    $voucherItem->voucherEntry?->voucher_no,
                    $voucherItem->item?->code,
                    $voucherItem->item?->name,
                    $voucherItem->quantity,
                    $voucherItem->uom,
                    $voucherItem->rate,
                    $voucherItem->receivedBy?->name,
                ];
                fputcsv($file, $row);
            }

            fclose($file);
        }, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="voucher-items.csv"',
        ]);
    }
}
