<x-Layout title="BOM {{ $bom->bom_number }}">
    <div class="page-header">
        <div>
            <h1>{{ $bom->bom_number }} — {{ $bom->fg_name }}</h1>
            <p>{{ $bom->fg_model ?: 'No FG model specified' }}</p>
        </div>
        <div class="topbar-actions">
            @can('boms.edit')
                <a class="btn btn-secondary" href="{{ route('bom.edit', $bom) }}">Edit BOM</a>
            @endcan
            @can('bom_items.create')
                <a class="btn" href="{{ route('bomItem.create', ['bom_number' => $bom->bom_number]) }}">Add BOM Item</a>
            @endcan
        </div>
    </div>
    @if ($bom->description)
        <p>{{ $bom->description }}</p>
    @endif

    @can('bom_items.view')
        <div class="page-header"><div><h2>BOM Items</h2></div></div>
        <section class="content-card table-wrap">
            <table>
                <thead><tr><th>Item</th><th>Consumption per Unit</th><th>Actions</th></tr></thead>
                <tbody>
                    @forelse ($bom->bomItems as $bomItem)
                        <tr>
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
                        <tr><td colspan="3">No items have been added to this BOM.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    @endcan

    @can('projects.view')
        <div class="page-header" style="margin-top: 28px"><div><h2>Projects using this BOM</h2></div></div>
        <section class="content-card table-wrap">
            <table>
                <thead><tr><th>Project Number</th><th>Customer</th><th>Order Qty</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse ($bom->projects as $project)
                        <tr>
                            <td><a href="{{ route('project.show', $project) }}">{{ $project->project_number }}</a></td>
                            <td>
                                @if (Auth::user()->canAccess('parties.view') && $project->customer)
                                    <a href="{{ route('party.show', $project->customer) }}">{{ $project->customer->name }}</a>
                                @else
                                    —
                                @endif
                            </td>
                            <td>{{ $project->order_qty }}</td>
                            <td>{{ $project->status }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4">No projects use this BOM yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    @endcan
</x-Layout>
