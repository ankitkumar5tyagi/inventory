<x-Layout title="Godowns">
    <div class="page-header">
        <div><h1>Godowns</h1><p>Select a godown to view its details and stored items.</p></div>
        <a class="btn" href="{{ route('godown.create') }}">Add Godown</a>
    </div>
    <section class="content-card table-wrap">
        <table>
            <thead><tr><th>Name</th><th>Description</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse ($godowns as $godown)
                    <tr onclick="window.location='{{ route('godown.show', $godown) }}'" style="cursor: pointer;">
                        <td><strong>{{ $godown->name }}</strong></td>
                        <td>{{ $godown->description }}</td>
                        <td class="table-actions">
                            <a class="warningbtn" href="{{ route('godown.edit', $godown) }}">Edit</a>
                            <form action="{{ route('godown.destroy', $godown) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="dangerbtn" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3">No godowns have been created yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
</x-Layout>
