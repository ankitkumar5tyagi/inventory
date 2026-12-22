<x-Layout title="Group {{ $group->name }}">
    <div class="page-header">
        <div><h1>{{ $group->name }}</h1><p>{{ $group->description }}</p></div>
        @can('groups.edit')
            <a class="btn btn-secondary" href="{{ route('group.edit', $group) }}">Edit Group</a>
        @endcan
    </div>
    @can('items.view')
        <section class="content-card table-wrap">
            <table>
                <thead><tr><th>Code</th><th>Item</th><th>Category</th><th>UOM</th></tr></thead>
                <tbody>
                    @forelse ($group->item as $item)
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
                                @if (Auth::user()->canAccess('units.view'))
                                    <a href="{{ route('uom.show', $item->uom) }}">{{ $item->uom->name }}</a>
                                @else
                                    —
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4">No items are assigned to this group.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    @endcan
</x-Layout>
