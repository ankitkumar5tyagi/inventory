<?php

namespace App\Http\Controllers;

use App\Models\Bom;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BomController extends Controller
{
    public function index()
    {
        $boms = Bom::withCount(['bomItems', 'projects'])->orderBy('bom_number')->get();

        return view('bom.index', compact('boms'));
    }

    public function create()
    {
        return view('bom.create');
    }

    public function store(Request $request)
    {
        $fields = $request->validate([
            'bom_number' => ['required', 'string', 'max:64', Rule::unique('boms', 'bom_number')],
            'fg_name' => ['required', 'string', 'max:255'],
            'fg_model' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $bom = Bom::create($fields);

        if ($request->expectsJson()) {
            return response()->json([
                'value' => $bom->bom_number,
                'label' => "{$bom->bom_number} — {$bom->fg_name}",
            ], 201);
        }

        return redirect()->route('bom.index')->with('success', 'BOM created successfully.');
    }

    public function show(Bom $bom)
    {
        $bom->load(['bomItems.item', 'projects.customer', 'projects.projectGroup']);

        return view('bom.show', compact('bom'));
    }

    public function edit(Bom $bom)
    {
        return view('bom.edit', compact('bom'));
    }

    public function update(Request $request, Bom $bom)
    {
        $fields = $request->validate([
            'bom_number' => [
                'required',
                'string',
                'max:64',
                Rule::unique('boms', 'bom_number')->ignore($bom->bom_number, 'bom_number'),
            ],
            'fg_name' => ['required', 'string', 'max:255'],
            'fg_model' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $bom->update($fields);

        return redirect()->route('bom.show', $bom)->with('success', 'BOM updated successfully.');
    }

    public function destroy(Bom $bom)
    {
        if ($bom->bomItems()->exists() || $bom->projects()->exists()) {
            return back()->with('error', 'This BOM is in use and cannot be deleted.');
        }

        $bom->delete();

        return redirect()->route('bom.index')->with('success', 'BOM deleted successfully.');
    }
}
