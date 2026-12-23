<?php

namespace App\Http\Controllers;

use App\Models\Party;
use App\Models\PartyGroup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

/** Manages parties and the party CSV export. */
class PartyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $parties = Party::with('partyGroup')->get();

        return view('party.index', ['parties' => $parties]);
    }

    public function addParty(Request $request)
    {
        $partyGroup_id = $request->get('partyGroup');
        $partyGroup = partyGroup::findOrFail($partyGroup_id);
        $partyGroups = PartyGroup::all();

        return view('party.create', compact('partyGroup', 'partyGroups'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $partyGroups = PartyGroup::all();
        $partyGroup = new \stdClass;
        $partyGroup->id = 'na';

        return view('party.create', compact('partyGroups', 'partyGroup'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $field = $request->validate([
            'party_group_id' => 'required',
            'name' => 'required|max:20',
            'email' => 'nullable|email|unique:parties',
            'phone' => 'nullable|digits:10',
            'address' => 'nullable',
            'company' => 'nullable',
            'pan' => 'nullable',
            'gst' => 'nullable',
            'status' => 'nullable',
        ]);

        $party = new Party;
        $party->party_group_id = $request->party_group_id;
        $party->name = $request->name;
        $party->email = $request->email;
        $party->phone = $request->phone;
        $party->address = $request->address;
        $party->company = $request->company;
        $party->pan = $request->pan;
        $party->gst = $request->gst;
        $party->status = $request->status;
        $party->save();

        if ($request->expectsJson()) {
            return response()->json([
                'value' => $party->id,
                'label' => $party->name,
            ], 201);
        }

        return redirect()->route('partyGroup.show', $request->party_group_id);
    }

    /**
     * Display the specified resource.
     */
    public function show(Party $party)
    {
        $relations = ['partyGroup', 'voucherEntry.voucher', 'projects.bom', 'projects.projectGroup'];
        if (request()->user()->canAccess('items.view')) {
            $relations[] = 'suppliedItems.category';
            $relations[] = 'suppliedItems.uom';
        }
        $party->load($relations);

        return view('party.show', compact('party'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Party $party)
    {
        $partyGroups = PartyGroup::orderBy('name')->get();

        return view('party.edit', compact('party', 'partyGroups'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Party $party)
    {
        $field = $request->validate([
            'party_group_id' => 'required',
            'name' => 'required|max:20',
            'email' => 'nullable|email',
            'phone' => 'nullable|digits:10',
            'address' => 'nullable',
            'company' => 'nullable',
            'pan' => 'nullable',
            'gst' => 'nullable',
            'status' => 'nullable',
        ]);

        $party->update($field);

        return redirect()->route('partyGroup.show', $party->party_group_id);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Party $party)
    {
        $partyGroupId = $party->party_group_id;
        if (! $this->deleteUnlessReferenced($party)) {
            return back()->with('error', 'This party is in use and cannot be deleted.');
        }

        return redirect()->route('partyGroup.show', $partyGroupId)->with('success', 'Party deleted successfully.');
    }

    public function export()
    {
        $parties = Party::all();

        $filename = 'parties.csv';
        $headers = [
            'Content-type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=$filename",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $columns = ['Name', 'Email', 'Phone', 'Address', 'Company', 'Status'];

        $callback = function () use ($parties, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns); // Header row

            foreach ($parties as $party) {
                fputcsv($file, [
                    $party->name,
                    $party->email,
                    $party->phone,
                    $party->address,
                    $party->company,
                    $party->status ? 'Active' : 'Inactive', // Optional status label
                ]);
            }

            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }
}
