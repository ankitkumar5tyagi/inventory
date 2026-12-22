<x-Layout title="Project {{ $project->project_number }}">
    <div class="page-header">
        <div><h1>Project {{ $project->project_number }}</h1><p>{{ $project->status }}</p></div>
        <a class="btn" href="{{ route('project.edit', $project) }}">Edit Project</a>
    </div>
    <section class="content-card table-wrap">
        <table>
            <tbody>
                <tr><th>Customer</th><td><a href="{{ route('party.show', $project->customer) }}">{{ $project->customer->name }}</a></td></tr>
                <tr><th>BOM</th><td><a href="{{ route('bom.show', $project->bom) }}">{{ $project->bom->bom_number }} — {{ $project->bom->fg_name }}</a></td></tr>
                <tr><th>Project Group</th><td><a href="{{ route('projectGroup.show', $project->projectGroup) }}">{{ $project->projectGroup->name }}</a></td></tr>
                <tr><th>Order Qty</th><td>{{ $project->order_qty }}</td></tr>
                <tr><th>Start Date</th><td>{{ $project->start_date?->format('d M Y') }}</td></tr>
                <tr><th>Closed Date</th><td>{{ $project->closed_date?->format('d M Y') }}</td></tr>
            </tbody>
        </table>
    </section>
    <div class="page-header" style="margin-top: 28px"><div><h2>Components in assigned BOM</h2></div></div>
    <section class="content-card table-wrap">
        <table>
            <thead><tr><th>Item</th><th>Consumption per Unit</th><th>Required for Order</th></tr></thead>
            <tbody>
                @forelse ($project->bom->bomItems as $bomItem)
                    <tr>
                        <td><a href="{{ route('item.show', $bomItem->item) }}">{{ $bomItem->item->name }} ({{ $bomItem->item->code }})</a></td>
                        <td>{{ $bomItem->consumption_per_unit }}</td>
                        <td>{{ number_format((float) $bomItem->consumption_per_unit * (float) $project->order_qty, 4) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3">No components have been added to this BOM.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
</x-Layout>
