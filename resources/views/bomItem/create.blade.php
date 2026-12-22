<x-Layout title="Add BOM Item">
    <div class="page-header"><div><h1>Add BOM Item</h1><p>Choose an inventory item and define its per-unit consumption.</p></div></div>
    @if ($items->isEmpty() || $boms->isEmpty())
        <div class="flash-message error" role="alert">
            <span>Create at least one inventory item and one BOM before adding a BOM item.</span>
        </div>
    @endif
    <section class="form-card">
        <form action="{{ route('bomItem.store') }}" method="POST">
            @csrf
            <div class="inputdiv">
                <label for="item_id">BOM Item</label>
                <div class="select-with-action">
                    <select id="item_id" name="item_id" required>
                        <option value="">Select an item</option>
                        @foreach ($items as $item)
                            <option value="{{ $item->id }}" {{ old('item_id') == $item->id ? 'selected' : '' }}>{{ $item->name }} ({{ $item->code }})</option>
                        @endforeach
                    </select>
                    <x-quick-add-button entity="item" target="item_id" label="Item" />
                </div>
                @error('item_id') <span class="text-red-600">{{ $message }}</span> @enderror
            </div>
            <div class="inputdiv">
                <label for="consumption_per_unit">Consumption per Unit</label>
                <input id="consumption_per_unit" name="consumption_per_unit" type="number" step="0.0001" min="0.0001" value="{{ old('consumption_per_unit') }}" required>
                @error('consumption_per_unit') <span class="text-red-600">{{ $message }}</span> @enderror
            </div>
            <div class="inputdiv">
                <label for="bom_number">BOM Number</label>
                <div class="select-with-action">
                    {{-- Submit the editable BOM number; the controller stores its stable ID. --}}
                    <select id="bom_number" name="bom_number" required>
                        <option value="">Select a BOM</option>
                        @foreach ($boms as $bom)
                            <option value="{{ $bom->bom_number }}" {{ old('bom_number', $selectedBomNumber) == $bom->bom_number ? 'selected' : '' }}>{{ $bom->bom_number }} — {{ $bom->fg_name }}</option>
                        @endforeach
                    </select>
                    <x-quick-add-button entity="bom" target="bom_number" label="BOM" />
                </div>
                @error('bom_number') <span class="text-red-600">{{ $message }}</span> @enderror
            </div>
            <div class="form-actions">
                <a class="btn btn-secondary" href="{{ route('bomItem.index') }}">Cancel</a>
                <button class="btn" type="submit" {{ $items->isEmpty() || $boms->isEmpty() ? 'disabled' : '' }}>Add Item</button>
            </div>
        </form>
    </section>
</x-Layout>
