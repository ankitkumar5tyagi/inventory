<x-Layout title="Godown {{ $godown->name }}">
    <div class="page-header">
        <div><h1>{{ $godown->name }}</h1><p>{{ $godown->description }}</p></div>
        <a class="btn btn-secondary" href="{{ route('godown.edit', $godown) }}">Edit Godown</a>
    </div>
    <section class="content-card table-wrap">
        <table>
            <thead><tr><th>Code</th><th>Item</th><th>Category</th><th>UOM</th></tr></thead>
            <tbody>
                @forelse ($godown->item as $item)
                    <tr>
                        <td><a href="{{ route('item.show', $item) }}">{{ $item->code }}</a></td>
                        <td><a href="{{ route('item.show', $item) }}">{{ $item->name }}</a></td>
                        <td><a href="{{ route('category.show', $item->category) }}">{{ $item->category->name }}</a></td>
                        <td><a href="{{ route('uom.show', $item->uom) }}">{{ $item->uom->name }}</a></td>
                    </tr>
                @empty
                    <tr><td colspan="4">No items are stored in this godown.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
</x-Layout>
