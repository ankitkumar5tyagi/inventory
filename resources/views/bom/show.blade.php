<x-Layout title="BOM {{ $bom->bom_number }}">
    <div class="page-header">
        <div>
            <h1>{{ $bom->bom_number }} — {{ $bom->fg_name }}</h1>
            <p>{{ $bom->fg_model ?: 'No FG model specified' }}</p>
        </div>
        <div class="topbar-actions">
            <a class="btn btn-secondary" href="{{ route('bom.edit', $bom) }}">Edit BOM</a>
            <a class="btn" href="{{ route('bomItem.create', ['bom_number' => $bom->bom_number]) }}">Add BOM Item</a>
        </div>
    </div>
    @if ($bom->description)
        <p>{{ $bom->description }}</p>
    @endif

    <div class="page-header"><div><h2>BOM Items</h2></div></div>
    <section class="content-card table-wrap">
        <table>
            <thead><tr><th>Item</th><th>Consumption per Unit</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse ($bom->bomItems as $bomItem)
                    <tr>
                        <td><a href="{{ route('item.show', $bomItem->item) }}">{{ $bomItem->item->name }} ({{ $bomItem->item->code }})</a></td>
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
                    <tr><td colspan="3">No items have been added to this BOM.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>

    <div class="page-header" style="margin-top: 28px"><div><h2>Projects using this BOM</h2></div></div>
    <section class="content-card table-wrap">
        <table>
            <thead><tr><th>Project Number</th><th>Customer</th><th>Order Qty</th><th>Status</th></tr></thead>
            <tbody>
                @forelse ($bom->projects as $project)
                    <tr>
                        <td><a href="{{ route('project.show', $project) }}">{{ $project->project_number }}</a></td>
                        <td><a href="{{ route('party.show', $project->customer) }}">{{ $project->customer->name }}</a></td>
                        <td>{{ $project->order_qty }}</td>
                        <td>{{ $project->status }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4">No projects use this BOM yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
</x-Layout>
