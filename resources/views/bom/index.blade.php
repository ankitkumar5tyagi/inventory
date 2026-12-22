<x-Layout title="Bills of Material">
    <div class="page-header">
        <div>
            <h1>Bills of Material</h1>
            <p>Manage finished goods and their component lists.</p>
        </div>
        <div class="topbar-actions">
            @can('bom_items.view')
                <a class="btn btn-secondary" href="{{ route('bomItem.index') }}">Manage BOM Items</a>
            @endcan
            @can('boms.create')
                <a class="btn" href="{{ route('bom.create') }}">Add BOM</a>
            @endcan
        </div>
    </div>

    <section class="content-card table-wrap">
        <table>
            <thead>
                <tr>
                    <th>BOM Number</th>
                    <th>FG Name</th>
                    <th>FG Model</th>
                    @can('bom_items.view')<th>BOM Items</th>@endcan
                    @can('projects.view')<th>Projects</th>@endcan
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($boms as $bom)
                    <tr onclick="window.location='{{ route('bom.show', $bom) }}'" style="cursor: pointer;">
                        <td><strong>{{ $bom->bom_number }}</strong></td>
                        <td>{{ $bom->fg_name }}</td>
                        <td>{{ $bom->fg_model }}</td>
                        @can('bom_items.view')<td>{{ $bom->bom_items_count }}</td>@endcan
                        @can('projects.view')<td>{{ $bom->projects_count }}</td>@endcan
                        <td class="table-actions">
                            @can('boms.edit')
                                <a class="warningbtn" href="{{ route('bom.edit', $bom) }}">Edit</a>
                            @endcan
                            @can('boms.delete')
                                <form action="{{ route('bom.destroy', $bom) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button class="dangerbtn" type="submit">Delete</button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6">No BOMs have been created yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
</x-Layout>
