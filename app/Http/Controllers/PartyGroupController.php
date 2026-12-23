<?php

namespace App\Http\Controllers;

use App\Models\PartyGroup;
use Illuminate\Http\Request;

/** Manages party groups and their customer/supplier classifications. */
class PartyGroupController extends Controller
{
    private const PARTY_TYPES = [
        'Customer',
        'Supplier',
        'Job Worker',
        'Employee',
        'Internal Department',
        'Other',
    ];

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $groupTypes = PartyGroup::query()
            ->select('type')
            ->selectRaw('COUNT(*) as party_groups_count')
            ->groupBy('type')
            ->orderBy('type')
            ->get();
        $selectedType = (string) $request->query('type', 'all');
        $availableTypes = $groupTypes->map(fn ($groupType) => $groupType->type ?? 'unclassified');

        if ($selectedType !== 'all' && ! $availableTypes->containsStrict($selectedType)) {
            $selectedType = 'all';
        }

        $partyGroups = PartyGroup::query()
            ->when($selectedType !== 'all', function ($query) use ($selectedType) {
                if ($selectedType === 'unclassified') {
                    $query->whereNull('type');
                } else {
                    $query->where('type', $selectedType);
                }
            })
            ->orderBy('name')
            ->get();

        return view('partyGroup.index', compact('partyGroups', 'groupTypes', 'selectedType'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('partyGroup.create', ['partyTypes' => self::PARTY_TYPES]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $fields = $request->validate([
            'name' => 'required|string|max:255',
            'type' => ['required', 'string', \Illuminate\Validation\Rule::in(self::PARTY_TYPES)],
        ]);
        $partyGroup = PartyGroup::create($fields);

        if ($request->expectsJson()) {
            return response()->json([
                'value' => $partyGroup->id,
                'label' => $partyGroup->name,
            ], 201);
        }

        return redirect()->route('partyGroup.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(PartyGroup $partyGroup)
    {
        $partyGroup->load('party.partyGroup');

        return view('partyGroup.show', compact('partyGroup'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PartyGroup $partyGroup)
    {
        return view('partyGroup.edit', [
            'partyGroup' => $partyGroup,
            'partyTypes' => self::PARTY_TYPES,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, partyGroup $partyGroup)
    {
        $fields = $request->validate([
            'name' => 'required|string|max:255',
            'type' => ['required', 'string', \Illuminate\Validation\Rule::in(self::PARTY_TYPES)],
        ]);
        $partyGroup->update($fields);

        return redirect()->route('partyGroup.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(partyGroup $partyGroup)
    {
        if (! $this->deleteUnlessReferenced($partyGroup)) {
            return back()->with('error', 'This party group is in use and cannot be deleted.');
        }

        return redirect()->route('partyGroup.index')->with('success', 'Party group deleted successfully.');
    }
}
