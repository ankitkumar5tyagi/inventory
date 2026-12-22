<x-Layout title="Edit Project Group">
    <div class="page-header"><div><h1>Edit Project Group</h1></div></div>
    <section class="form-card">
        <form action="{{ route('projectGroup.update', $projectGroup) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="inputdiv">
                <label for="name">Name</label>
                <input id="name" name="name" value="{{ old('name', $projectGroup->name) }}" required>
                @error('name') <span class="text-red-600">{{ $message }}</span> @enderror
            </div>
            <div class="inputdiv">
                <label for="description">Description</label>
                <textarea id="description" name="description">{{ old('description', $projectGroup->description) }}</textarea>
                @error('description') <span class="text-red-600">{{ $message }}</span> @enderror
            </div>
            <div class="form-actions">
                <a class="btn btn-secondary" href="{{ route('projectGroup.index') }}">Cancel</a>
                <button class="btn" type="submit">Save Changes</button>
            </div>
        </form>
    </section>
</x-Layout>
