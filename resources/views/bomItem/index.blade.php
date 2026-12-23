<x-Layout title="BOM Items">
    <div class="page-header">
        <div><h1>BOM Items</h1><p>Define item consumption for each bill of material.</p></div>
        @can('bom_items.create')
            <a class="btn" href="{{ route('bomItem.create') }}">Add BOM Item</a>
        @endcan
    </div>
    <section class="content-card table-wrap">
        @can('bom_items.delete')
            <x-bulk-delete-form id="bulk-delete-bom-items" :action="route('bulkDelete', ['entity' => 'bomItem'])" label="BOM items" />
        @endcan
        <table>
            <thead><tr>@can('bom_items.delete')<th>Select</th>@endcan<th>BOM Number</th><th>BOM Item</th><th>Consumption per Unit</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse ($bomItems as $bomItem)
                    <tr onclick="window.location='{{ route('bom.show', $bomItem->bom) }}'" style="cursor: pointer;">
                        @can('bom_items.delete')
                            <td><x-bulk-delete-checkbox form="bulk-delete-bom-items" :value="$bomItem->id" :label="$bomItem->item->name" /></td>
                        @endcan
                        <td>
                            @if (Auth::user()->canAccess('boms.view'))
                                <a href="{{ route('bom.show', $bomItem->bom) }}"><strong>{{ $bomItem->bom->bom_number }}</strong></a>
                            @else
                                —
                            @endif
                        </td>
                        <td>
                            @if (Auth::user()->canAccess('items.view'))
                                <a href="{{ route('item.show', $bomItem->item) }}">{{ $bomItem->item->name }} ({{ $bomItem->item->code }})</a>
                            @else
                                —
                            @endif
                        </td>
                        <td>{{ $bomItem->consumption_per_unit }}</td>
                        <td class="table-actions">
                            @can('bom_items.edit')
                                <a class="warningbtn" href="{{ route('bomItem.edit', $bomItem) }}">Edit</a>
                            @endcan
                            @can('bom_items.delete')
                                <form action="{{ route('bomItem.destroy', $bomItem) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button class="dangerbtn" type="submit">Delete</button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="{{ Auth::user()->canAccess('bom_items.delete') ? 5 : 4 }}">No BOM items have been created yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
</x-Layout>
