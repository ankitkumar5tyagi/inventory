<x-Layout title="Edit BOM">
    <div class="page-header">
        <div><h1>Edit BOM</h1><p>Update BOM details. Changing the BOM number updates linked records.</p></div>
    </div>
    <section class="form-card">
        <form action="{{ route('bom.update', $bom) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="inputdiv">
                <label for="bom_number">BOM Number</label>
                <input id="bom_number" name="bom_number" value="{{ old('bom_number', $bom->bom_number) }}" maxlength="64" required>
                @error('bom_number') <span class="text-red-600">{{ $message }}</span> @enderror
            </div>
            <div class="inputdiv">
                <label for="fg_name">FG Name</label>
                <input id="fg_name" name="fg_name" value="{{ old('fg_name', $bom->fg_name) }}" required>
                @error('fg_name') <span class="text-red-600">{{ $message }}</span> @enderror
            </div>
            <div class="inputdiv">
                <label for="fg_model">FG Model</label>
                <input id="fg_model" name="fg_model" value="{{ old('fg_model', $bom->fg_model) }}">
                @error('fg_model') <span class="text-red-600">{{ $message }}</span> @enderror
            </div>
            <div class="inputdiv">
                <label for="description">Description</label>
                <textarea id="description" name="description">{{ old('description', $bom->description) }}</textarea>
                @error('description') <span class="text-red-600">{{ $message }}</span> @enderror
            </div>
            <div class="form-actions">
                <a class="btn btn-secondary" href="{{ route('bom.show', $bom) }}">Cancel</a>
                <button class="btn" type="submit">Save Changes</button>
            </div>
        </form>
    </section>
</x-Layout>
