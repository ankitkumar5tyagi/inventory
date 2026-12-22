<x-Layout title="Unit {{ $uom->name }}">
    <div class="page-header">
        <div><h1>{{ $uom->name }}</h1><p>{{ $uom->description }}</p></div>
        <a class="btn btn-secondary" href="{{ route('uom.edit', $uom) }}">Edit UOM</a>
    </div>
    <section class="content-card table-wrap">
        <table>
            <thead><tr><th>Code</th><th>Item</th><th>Category</th><th>Group</th></tr></thead>
            <tbody>
                @forelse ($uom->item as $item)
                    <tr>
                        <td><a href="{{ route('item.show', $item) }}">{{ $item->code }}</a></td>
                        <td><a href="{{ route('item.show', $item) }}">{{ $item->name }}</a></td>
                        <td><a href="{{ route('category.show', $item->category) }}">{{ $item->category->name }}</a></td>
                        <td><a href="{{ route('group.show', $item->group) }}">{{ $item->group->name }}</a></td>
                    </tr>
                @empty
                    <tr><td colspan="4">No items use this unit of measure.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
</x-Layout>
