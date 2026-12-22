<x-Layout title="Edit BOM Item">
    <div class="page-header"><div><h1>Edit BOM Item</h1></div></div>
    <section class="form-card">
        <form action="{{ route('bomItem.update', $bomItem) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="inputdiv">
                <label for="item_id">BOM Item</label>
                <div class="select-with-action">
                    <select id="item_id" name="item_id" required>
                        @foreach ($items as $item)
                            <option value="{{ $item->id }}" {{ old('item_id', $bomItem->item_id) == $item->id ? 'selected' : '' }}>{{ $item->name }} ({{ $item->code }})</option>
                        @endforeach
                    </select>
                    <x-quick-add-button entity="item" target="item_id" label="Item" />
                </div>
                @error('item_id') <span class="text-red-600">{{ $message }}</span> @enderror
            </div>
            <div class="inputdiv">
                <label for="consumption_per_unit">Consumption per Unit</label>
                <input id="consumption_per_unit" name="consumption_per_unit" type="number" step="0.0001" min="0.0001" value="{{ old('consumption_per_unit', $bomItem->consumption_per_unit) }}" required>
                @error('consumption_per_unit') <span class="text-red-600">{{ $message }}</span> @enderror
            </div>
            <div class="inputdiv">
                <label for="bom_number">BOM Number</label>
                <div class="select-with-action">
                    {{-- Submit the editable BOM number; the controller stores its stable ID. --}}
                    <select id="bom_number" name="bom_number" required>
                        @foreach ($boms as $bom)
                            <option value="{{ $bom->bom_number }}" {{ old('bom_number', $bomItem->bom->bom_number) == $bom->bom_number ? 'selected' : '' }}>{{ $bom->bom_number }} — {{ $bom->fg_name }}</option>
                        @endforeach
                    </select>
                    <x-quick-add-button entity="bom" target="bom_number" label="BOM" />
                </div>
                @error('bom_number') <span class="text-red-600">{{ $message }}</span> @enderror
            </div>
            <div class="form-actions">
                <a class="btn btn-secondary" href="{{ route('bom.show', $bomItem->bom) }}">Cancel</a>
                <button class="btn" type="submit">Save Changes</button>
            </div>
        </form>
    </section>
</x-Layout>
