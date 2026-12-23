<x-Layout title="Items">
    <div class="page-header">
        <div><h1>Items</h1><p>Select an item to view its complete details.</p></div>
        <div class="page-header-actions">
            @can('items.export')
                <a class="btn btn-secondary" href="{{ route('items.export') }}">Download</a>
            @endcan
            @can('items.create')
                <a class="btn" href="{{ route('item.create') }}">Add Item</a>
            @endcan
        </div>
    </div>

    <section class="content-card item-filter-card">
        <form class="item-filter-form" method="GET" action="{{ route('item.index') }}">
            <label>
                <span>Search items</span>
                <input type="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Code, name, or description">
            </label>
            <label>
                <span>Category</span>
                <select name="category_id">
                    <option value="">All categories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(($filters['category_id'] ?? '') == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </label>
            <label>
                <span>Group</span>
                <select name="group_id">
                    <option value="">All groups</option>
                    @foreach ($groups as $group)
                        <option value="{{ $group->id }}" @selected(($filters['group_id'] ?? '') == $group->id)>{{ $group->name }}</option>
                    @endforeach
                </select>
            </label>
            <label>
                <span>Godown</span>
                <select name="godown_id">
                    <option value="">All godowns</option>
                    @foreach ($godowns as $godown)
                        <option value="{{ $godown->id }}" @selected(($filters['godown_id'] ?? '') == $godown->id)>{{ $godown->name }}</option>
                    @endforeach
                </select>
            </label>
            <label>
                <span>Status</span>
                <select name="status">
                    <option value="">All statuses</option>
                    <option value="active" @selected(($filters['status'] ?? '') === 'active')>Active</option>
                    <option value="inactive" @selected(($filters['status'] ?? '') === 'inactive')>Inactive</option>
                </select>
            </label>
            <div class="item-filter-actions">
                <button class="btn" type="submit">Filter</button>
                <a class="btn btn-secondary" href="{{ route('item.index') }}">Reset</a>
            </div>
        </form>
    </section>

    <section class="content-card table-wrap">
        <div class="table-toolbar">
            <h2>Items</h2>
            <span>{{ $items->count() }} {{ \Illuminate\Support\Str::plural('item', $items->count()) }}</span>
        </div>
        @can('items.delete')
            <x-bulk-delete-form id="bulk-delete-items" :action="route('bulkDelete', ['entity' => 'item'])" label="items" />
        @endcan
        <table>
            <thead>
                <tr>
                    @can('items.delete')<th>Select</th>@endcan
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
                        @can('items.delete')
                            <td><x-bulk-delete-checkbox form="bulk-delete-items" :value="$item->id" :label="$item->name" /></td>
                        @endcan
                        <td>{{ $item->code }}</td>
                        <td><strong>{{ $item->name }}</strong></td>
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
                        <td>{{ $item->opening }}</td>
                        <td>{{ $item->status ? 'Active' : 'Inactive' }}</td>
                        <td class="table-actions">
                            @can('items.edit')
                                <a class="warningbtn" href="{{ route('item.edit', $item) }}">Edit</a>
                            @endcan
                            @can('items.delete')
                                <form action="{{ route('item.destroy', $item) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button class="dangerbtn" type="submit">Delete</button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="{{ Auth::user()->canAccess('items.delete') ? 8 : 7 }}">No items have been created yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
</x-Layout>
