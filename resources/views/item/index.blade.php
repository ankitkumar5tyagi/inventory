<x-Layout title="Items">
    <div class="page-header">
        <div><h1>Items</h1><p>Select an item to view its complete details.</p></div>
        <div class="page-header-actions">
            <a class="btn btn-secondary" href="{{ route('items.export') }}">Download</a>
            <a class="btn" href="{{ route('item.create') }}">Add Item</a>
        </div>
    </div>

    <section class="content-card table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Item</th>
                    <th>Category</th>
                    <th>UOM</th>
                    <th>Opening Stock</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr onclick="window.location='{{ route('item.show', $item) }}'" style="cursor: pointer;">
                        <td>{{ $item->code }}</td>
                        <td><strong>{{ $item->name }}</strong></td>
                        <td>{{ $item->category->name }}</td>
                        <td>{{ $item->uom->name }}</td>
                        <td>{{ $item->opening }}</td>
                        <td>{{ $item->status ? 'Active' : 'Inactive' }}</td>
                        <td class="table-actions">
                            <a class="warningbtn" href="{{ route('item.edit', $item) }}">Edit</a>
                            <form action="{{ route('item.destroy', $item) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="dangerbtn" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7">No items have been created yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
</x-Layout>
