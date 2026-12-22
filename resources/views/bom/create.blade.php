<x-Layout title="Create BOM">
    <div class="page-header">
        <div><h1>Create BOM</h1><p>Add a bill of material for a finished good.</p></div>
    </div>
    <section class="form-card">
        <form action="{{ route('bom.store') }}" method="POST">
            @csrf
            <div class="inputdiv">
                <label for="bom_number">BOM Number</label>
                <input id="bom_number" name="bom_number" value="{{ old('bom_number') }}" maxlength="64" required>
                @error('bom_number') <span class="text-red-600">{{ $message }}</span> @enderror
            </div>
            <div class="inputdiv">
                <label for="fg_name">FG Name</label>
                <input id="fg_name" name="fg_name" value="{{ old('fg_name') }}" required>
                @error('fg_name') <span class="text-red-600">{{ $message }}</span> @enderror
            </div>
            <div class="inputdiv">
                <label for="fg_model">FG Model</label>
                <input id="fg_model" name="fg_model" value="{{ old('fg_model') }}">
                @error('fg_model') <span class="text-red-600">{{ $message }}</span> @enderror
            </div>
            <div class="inputdiv">
                <label for="description">Description</label>
                <textarea id="description" name="description">{{ old('description') }}</textarea>
                @error('description') <span class="text-red-600">{{ $message }}</span> @enderror
            </div>
            <div class="form-actions">
                <a class="btn btn-secondary" href="{{ route('bom.index') }}">Cancel</a>
                <button class="btn" type="submit">Create BOM</button>
            </div>
        </form>
    </section>
</x-Layout>
