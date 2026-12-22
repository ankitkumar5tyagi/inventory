<x-Layout title="Create Project Group">
    <div class="page-header"><div><h1>Create Project Group</h1></div></div>
    <section class="form-card">
        <form action="{{ route('projectGroup.store') }}" method="POST">
            @csrf
            <div class="inputdiv">
                <label for="name">Name</label>
                <input id="name" name="name" value="{{ old('name') }}" required>
                @error('name') <span class="text-red-600">{{ $message }}</span> @enderror
            </div>
            <div class="inputdiv">
                <label for="description">Description</label>
                <textarea id="description" name="description">{{ old('description') }}</textarea>
                @error('description') <span class="text-red-600">{{ $message }}</span> @enderror
            </div>
            <div class="form-actions">
                <a class="btn btn-secondary" href="{{ route('projectGroup.index') }}">Cancel</a>
                <button class="btn" type="submit">Create Group</button>
            </div>
        </form>
    </section>
</x-Layout>
