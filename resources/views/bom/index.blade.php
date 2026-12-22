<x-Layout title="Bills of Material">
    <div class="page-header">
        <div>
            <h1>Bills of Material</h1>
            <p>Manage finished goods and their component lists.</p>
        </div>
        <div class="topbar-actions">
            <a class="btn btn-secondary" href="{{ route('bomItem.index') }}">Manage BOM Items</a>
            <a class="btn" href="{{ route('bom.create') }}">Add BOM</a>
        </div>
    </div>

    <section class="content-card table-wrap">
        <table>
            <thead>
                <tr>
                    <th>BOM Number</th>
                    <th>FG Name</th>
                    <th>FG Model</th>
                    <th>BOM Items</th>
                    <th>Projects</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($boms as $bom)
                    <tr onclick="window.location='{{ route('bom.show', $bom) }}'" style="cursor: pointer;">
                        <td><strong>{{ $bom->bom_number }}</strong></td>
                        <td>{{ $bom->fg_name }}</td>
                        <td>{{ $bom->fg_model }}</td>
                        <td>{{ $bom->bom_items_count }}</td>
                        <td>{{ $bom->projects_count }}</td>
                        <td class="table-actions">
                            <a class="warningbtn" href="{{ route('bom.edit', $bom) }}">Edit</a>
                            <form action="{{ route('bom.destroy', $bom) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="dangerbtn" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6">No BOMs have been created yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
</x-Layout>
