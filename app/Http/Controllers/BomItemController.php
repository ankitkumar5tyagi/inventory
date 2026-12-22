<?php

namespace App\Http\Controllers;

use App\Models\Bom;
use App\Models\BomItem;
use App\Models\Item;
use Illuminate\Http\Request;

class BomItemController extends Controller
{
    public function index()
    {
        $bomItems = BomItem::with(['item', 'bom'])->orderBy('bom_number')->get();

        return view('bomItem.index', compact('bomItems'));
    }

    public function create()
    {
        $items = Item::orderBy('name')->get();
        $boms = Bom::orderBy('bom_number')->get();

        return view('bomItem.create', [
            'items' => $items,
            'boms' => $boms,
            'selectedBomNumber' => request('bom_number'),
        ]);
    }

    public function store(Request $request)
    {
        $fields = $request->validate([
            'item_id' => ['required', 'integer', 'exists:items,id'],
            'consumption_per_unit' => ['required', 'numeric', 'gt:0'],
            'bom_number' => ['required', 'string', 'exists:boms,bom_number'],
        ]);

        BomItem::create($fields);

        return redirect()->route('bom.show', $fields['bom_number'])->with('success', 'BOM item added successfully.');
    }

    public function edit(BomItem $bomItem)
    {
        $items = Item::orderBy('name')->get();
        $boms = Bom::orderBy('bom_number')->get();

        return view('bomItem.edit', compact('bomItem', 'items', 'boms'));
    }

    public function update(Request $request, BomItem $bomItem)
    {
        $fields = $request->validate([
            'item_id' => ['required', 'integer', 'exists:items,id'],
            'consumption_per_unit' => ['required', 'numeric', 'gt:0'],
            'bom_number' => ['required', 'string', 'exists:boms,bom_number'],
        ]);

        $bomItem->update($fields);

        return redirect()->route('bom.show', $fields['bom_number'])->with('success', 'BOM item updated successfully.');
    }

    public function destroy(BomItem $bomItem)
    {
        $bomNumber = $bomItem->bom_number;
        $bomItem->delete();

        return redirect()->route('bom.show', $bomNumber)->with('success', 'BOM item deleted successfully.');
    }
}
