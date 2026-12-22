<x-Layout title="Units of Measure">
    <div class="page-header">
        <div><h1>Units of Measure</h1><p>Select a unit to view its details and related items.</p></div>
        @can('units.create')
            <a class="btn" href="{{ route('uom.create') }}">Add UOM</a>
        @endcan
    </div>
    <section class="content-card table-wrap">
        <table>
            <thead><tr><th>Name</th><th>Description</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse ($uoms as $uom)
                    <tr onclick="window.location='{{ route('uom.show', $uom) }}'" style="cursor: pointer;">
                        <td><strong>{{ $uom->name }}</strong></td>
                        <td>{{ $uom->description }}</td>
                        <td class="table-actions">
                            @can('units.edit')
                                <a class="warningbtn" href="{{ route('uom.edit', $uom) }}">Edit</a>
                            @endcan
                            @can('units.delete')
                                <form action="{{ route('uom.destroy', $uom) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button class="dangerbtn" type="submit">Delete</button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3">No units of measure have been created yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
</x-Layout>