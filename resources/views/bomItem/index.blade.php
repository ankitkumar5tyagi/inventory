<x-Layout title="BOM Items">
    <div class="page-header">
        <div><h1>BOM Items</h1><p>Define item consumption for each bill of material.</p></div>
        <a class="btn" href="{{ route('bomItem.create') }}">Add BOM Item</a>
    </div>
    <section class="content-card table-wrap">
        <table>
            <thead><tr><th>BOM Number</th><th>BOM Item</th><th>Consumption per Unit</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse ($bomItems as $bomItem)
                    <tr onclick="window.location='{{ route('bom.show', $bomItem->bom) }}'" style="cursor: pointer;">
                        <td><strong>{{ $bomItem->bom_number }}</strong></td>
                        <td>{{ $bomItem->item->name }} ({{ $bomItem->item->code }})</td>
                        <td>{{ $bomItem->consumption_per_unit }}</td>
                        <td class="table-actions">
                            <a class="warningbtn" href="{{ route('bomItem.edit', $bomItem) }}">Edit</a>
                            <form action="{{ route('bomItem.destroy', $bomItem) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="dangerbtn" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4">No BOM items have been created yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
</x-Layout>
