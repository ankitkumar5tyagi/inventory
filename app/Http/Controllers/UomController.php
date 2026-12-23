<?php

namespace App\Http\Controllers;

use App\Models\Uom;
use Illuminate\Http\Request;

/** Manages units of measure used by inventory items. */
class UomController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $uoms = Uom::all();

        return view('uom.index', compact('uoms'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('uom.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $field = $request->validate([
            'name' => 'required',
            'description' => 'required',
        ]);
        $uom = Uom::create($field);

        if ($request->expectsJson()) {
            return response()->json([
                'id' => $uom->id,
                'name' => $uom->name,
            ], 201);
        }

        return redirect()->route('uom.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Uom $uom)
    {
        $uom->load('item.category', 'item.group');

        return view('uom.show', compact('uom'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Uom $uom)
    {
        return view('uom.edit', compact('uom'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Uom $uom)
    {
        $field = $request->validate([
            'name' => 'required',
            'description' => 'required',
        ]);
        $uom->update($field);

        return redirect()->route('uom.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Uom $uom)
    {
        if (! $this->deleteUnlessReferenced($uom)) {
            return back()->with('error', 'This unit of measure is in use and cannot be deleted.');
        }

        return redirect()->route('uom.index')->with('success', 'Unit of measure deleted successfully.');
    }
}
