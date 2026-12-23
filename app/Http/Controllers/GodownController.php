<?php

namespace App\Http\Controllers;

use App\Models\Godown;
use Illuminate\Http\Request;

/** Manages warehouse records and their inventory items. */
class GodownController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $godowns = Godown::all();

        return view('godown.index', compact('godowns'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('godown.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $fields = $request->validate([
            'name' => 'required',
            'description' => 'required',
        ]);
        $godown = Godown::create($fields);

        if ($request->expectsJson()) {
            return response()->json([
                'id' => $godown->id,
                'name' => $godown->name,
            ], 201);
        }

        return redirect()->route('godown.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Godown $godown)
    {
        $godown->load('item.category', 'item.uom');

        return view('godown.show', compact('godown'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Godown $godown)
    {
        return view('godown.edit', compact('godown'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Godown $godown)
    {
        $fields = $request->validate([
            'name' => 'required',
            'description' => 'required',
        ]);
        $godown->update($fields);

        return redirect()->route('godown.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Godown $godown)
    {
        if (! $this->deleteUnlessReferenced($godown)) {
            return back()->with('error', 'This godown is in use and cannot be deleted.');
        }

        return redirect()->route('godown.index')->with('success', 'Godown deleted successfully.');
    }
}
