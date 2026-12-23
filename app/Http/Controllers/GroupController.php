<?php

namespace App\Http\Controllers;

use App\Models\Group;
use Illuminate\Http\Request;

/** Manages item groups used to classify inventory. */
class GroupController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $groups = Group::all();

        return view('group.index', compact('groups'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('group.create');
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
        $group = Group::create($fields);

        if ($request->expectsJson()) {
            return response()->json([
                'id' => $group->id,
                'name' => $group->name,
            ], 201);
        }

        return redirect()->route('group.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Group $group)
    {
        $group->load('item.category', 'item.uom');

        return view('group.show', compact('group'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Group $group)
    {
        return view('group.edit', compact('group'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Group $group)
    {
        $fields = $request->validate([
            'name' => 'required',
            'description' => 'required',
        ]);
        $group->update($fields);

        return redirect()->route('group.index');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Group $group)
    {
        if (! $this->deleteUnlessReferenced($group)) {
            return back()->with('error', 'This group is in use and cannot be deleted.');
        }

        return redirect()->route('group.index')->with('success', 'Group deleted successfully.');
    }
}
