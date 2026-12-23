<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Party;
use App\Models\Project;
use App\Models\User;
use App\Models\Voucher;
use App\Models\VoucherEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/** Creates and manages voucher headers together with their item lines. */
class VoucherEntryController extends Controller
{
    /**
     * List voucher entries with their voucher type and party.
     */
    public function index()
    {
        $voucherEntries = VoucherEntry::with(['voucher', 'party', 'authorizedBy', 'project'])->get();

        return view('voucherEntry.index', ['voucherEntries' => $voucherEntries]);
    }

    /** Prepare a new entry with options for the selected voucher type. */
    public function addVoucherEntry(Request $request)
    {
        $voucherId = $request->get('voucher');
        $voucher = Voucher::findOrFail($voucherId);
        $parties = Party::with('partyGroup')->orderBy('name')->get();
        $items = Item::with('uom')->orderBy('name')->get();
        $users = User::orderBy('name')->get();
        $projects = Project::orderBy('project_number')->get();

        return view('voucherEntry.create', compact('voucher', 'parties', 'items', 'users', 'projects'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $vouchers = Voucher::query()
            ->orderBy('type')
            ->orderBy('name')
            ->get();

        return view('voucherEntry.create', compact('vouchers'));
    }

    /** Validate and save an entry with its item lines. */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'voucher_id' => 'required|exists:vouchers,id',
            'date' => 'required|date',
            'voucher_no' => 'required|string',
            'party_id' => 'required|exists:parties,id',
            'authorized_by_user_id' => 'nullable|exists:users,id',
            'project_id' => 'nullable|exists:projects,id',
            'note' => 'nullable|string',
            'voucherItems' => 'required|array|min:1',
            'voucherItems.*.item_id' => 'required|exists:items,id',
            'voucherItems.*.quantity' => 'required|numeric|min:0.01',
            'voucherItems.*.uom' => 'required|string',
            'voucherItems.*.rate' => 'required|numeric|min:0',
            'voucherItems.*.received_by_user_id' => 'nullable|exists:users,id',
        ]);

        $voucherItems = $validated['voucherItems'];
        unset($validated['voucherItems']);

        $voucherEntry = Auth::user()->voucherEntry()->create($validated);
        $voucherEntry->voucherItem()->createMany($voucherItems);

        if ($request->expectsJson()) {
            return response()->json([
                'value' => $voucherEntry->id,
                'label' => "{$voucherEntry->voucher_no} — {$voucherEntry->voucher->name}",
            ], 201);
        }

        return redirect()->route('voucher.show', $voucherEntry->voucher_id);
    }

    /**
     * Display the specified resource.
     */
    public function show(VoucherEntry $voucherEntry)
    {
        $voucherEntry->load([
            'voucher',
            'party',
            'authorizedBy',
            'project',
            'user',
            'voucherItem.item',
            'voucherItem.receivedBy',
        ]);

        return view('voucherEntry.show', compact('voucherEntry'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(VoucherEntry $voucherEntry)
    {
        $voucherEntry->load([
            'voucher',
            'authorizedBy',
            'project',
            'voucherItem',
        ]);
        $parties = Party::with('partyGroup')->orderBy('name')->get();
        $items = Item::with('uom')->orderBy('name')->get();
        $users = User::orderBy('name')->get();
        $projects = Project::orderBy('project_number')->get();

        return view('voucherEntry.edit', compact('parties', 'voucherEntry', 'items', 'users', 'projects'));
    }

    /** Replace the entry details and its item lines with validated values. */
    public function update(Request $request, VoucherEntry $voucherEntry)
    {
        $validated = $request->validate([
            'voucher_id' => 'required|exists:vouchers,id',
            'date' => 'required|date',
            'voucher_no' => 'required|string',
            'party_id' => 'required|exists:parties,id',
            'authorized_by_user_id' => 'nullable|exists:users,id',
            'project_id' => 'nullable|exists:projects,id',
            'note' => 'nullable|string',
            'voucherItems' => 'required|array|min:1',
            'voucherItems.*.item_id' => 'required|exists:items,id',
            'voucherItems.*.quantity' => 'required|numeric|min:0.01',
            'voucherItems.*.uom' => 'required|string',
            'voucherItems.*.rate' => 'required|numeric|min:0',
            'voucherItems.*.received_by_user_id' => 'nullable|exists:users,id',
        ]);

        $voucherItems = $validated['voucherItems'];
        unset($validated['voucherItems']);

        $voucherEntry->update($validated);
        $voucherEntry->voucherItem()->delete();
        $voucherEntry->voucherItem()->createMany($voucherItems);

        return redirect()->route('voucher.show', $voucherEntry->voucher_id);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(VoucherEntry $voucherEntry)
    {
        $voucherId = $voucherEntry->voucher_id;
        if (! $this->deleteUnlessReferenced($voucherEntry)) {
            return back()->with('error', 'This voucher entry has items and cannot be deleted.');
        }

        return redirect()->route('voucher.show', $voucherId)->with('success', 'Voucher entry deleted successfully.');
    }
}
