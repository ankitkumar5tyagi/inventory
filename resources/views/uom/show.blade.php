<x-Layout title="Unit {{ $uom->name }}">
    <div class="page-header">
        <div><h1>{{ $uom->name }}</h1><p>{{ $uom->description }}</p></div>
        @can('units.edit')
            <a class="btn btn-secondary" href="{{ route('uom.edit', $uom) }}">Edit UOM</a>
        @endcan
    </div>
    @can('items.view')
        <section class="content-card table-wrap">
            <table>
                <thead><tr><th>Code</th><th>Item</th><th>Category</th><th>Group</th></tr></thead>
                <tbody>
                    @forelse ($uom->item as $item)
                        <tr>
                            <td><a href="{{ route('item.show', $item) }}">{{ $item->code }}</a></td>
                            <td><a href="{{ route('item.show', $item) }}">{{ $item->name }}</a></td>
                            <td>
                                @if (Auth::user()->canAccess('categories.view'))
                                    <a href="{{ route('category.show', $item->category) }}">{{ $item->category->name }}</a>
                                @else
                                    —
                                @endif
                            </td>
                            <td>
                                @if (Auth::user()->canAccess('groups.view'))
                                    <a href="{{ route('group.show', $item->group) }}">{{ $item->group->name }}</a>
                                @else
                                    —
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4">No items use this unit of measure.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    @endcan
</x-Layout>
