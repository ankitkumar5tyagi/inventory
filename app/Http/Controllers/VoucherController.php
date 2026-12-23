<?php

namespace App\Http\Controllers;

use App\Models\Voucher;
use App\Models\VoucherEntry;
use Illuminate\Http\Request;

/** Manages inbound and outbound voucher types. */
class VoucherController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $voucherGroups = Voucher::query()
            ->select('type')
            ->selectRaw('COUNT(*) as vouchers_count')
            ->groupBy('type')
            ->orderBy('type')
            ->get();

        $voucherQuery = Voucher::query()->orderBy('name');

        if (request()->user()->canAccess('voucher_entries.view')) {
            $voucherQuery->withCount('voucherEntry');
        }

        $vouchers = $voucherQuery->get();
        $voucherEntries = request()->user()->canAccess('voucher_entries.view')
            ? VoucherEntry::with(['voucher', 'party'])
                ->orderByDesc('date')
                ->orderByDesc('id')
                ->get()
            : collect();

        return view('voucher.index', compact('vouchers', 'voucherEntries'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('voucher.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $fields = $request->validate([
            'name' => 'required',
            'type' => 'required',
        ]);
        $voucher = Voucher::create($fields);

        if ($request->expectsJson()) {
            return response()->json([
                'value' => $voucher->id,
                'label' => $voucher->name,
            ], 201);
        }

        return redirect()->route('voucher.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Voucher $voucher)
    {
        if (request()->user()->canAccess('voucher_entries.view')) {
            $voucher->load('voucherEntry.party');
            $voucher->loadCount('voucherEntry');
        }

        return view('voucher.show', compact('voucher'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Voucher $voucher)
    {
        return view('voucher.edit', compact('voucher'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Voucher $voucher)
    {
        $fields = $request->validate([
            'name' => 'required',
            'type' => 'required',
        ]);
        $voucher->update($fields);

        return redirect()->route('voucher.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Voucher $voucher)
    {
        if (! $this->deleteUnlessReferenced($voucher)) {
            return back()->with('error', 'This voucher type is in use and cannot be deleted.');
        }

        return redirect()->route('voucher.index')->with('success', 'Voucher type deleted successfully.');
    }
}
