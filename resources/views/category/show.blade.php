<x-Layout>
    <div class="page-header">
        <div><h1>{{ $category->name }}</h1><p>Items in this category</p></div>
        @can('categories.edit')
            <a class="btn btn-secondary" href="{{ route('category.edit', $category) }}">Edit Category</a>
        @endcan
    </div>
    @can('items.view')
        <section class="content-card table-wrap">
            <table>
                <thead><tr><th>Code</th><th>Item</th><th>UOM</th><th>Group</th></tr></thead>
                <tbody>
                    @forelse ($items as $item)
                        <tr>
                            <td><a href="{{ route('item.show', $item) }}">{{ $item->code }}</a></td>
                            <td><a href="{{ route('item.show', $item) }}">{{ $item->name }}</a></td>
                            <td>
                                @if (Auth::user()->canAccess('units.view'))
                                    <a href="{{ route('uom.show', $item->uom) }}">{{ $item->uom->name }}</a>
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
                        <tr><td colspan="4">No items are assigned to this category.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    @endcan
</x-Layout>