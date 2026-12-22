<x-Layout title="Project {{ $project->project_number }}">
    <div class="page-header">
        <div><h1>Project {{ $project->project_number }}</h1><p>{{ $project->status }}</p></div>
        @can('projects.edit')
            <a class="btn" href="{{ route('project.edit', $project) }}">Edit Project</a>
        @endcan
    </div>
    <section class="content-card table-wrap">
        <table>
            <tbody>
                <tr><th>Customer</th><td>@if (Auth::user()->canAccess('parties.view') && $project->customer)<a href="{{ route('party.show', $project->customer) }}">{{ $project->customer->name }}</a>@else — @endif</td></tr>
                <tr><th>BOM</th><td>@if (Auth::user()->canAccess('boms.view') && $project->bom)<a href="{{ route('bom.show', $project->bom) }}">{{ $project->bom->bom_number }} — {{ $project->bom->fg_name }}</a>@else — @endif</td></tr>
                <tr><th>Project Group</th><td>@if (Auth::user()->canAccess('project_groups.view') && $project->projectGroup)<a href="{{ route('projectGroup.show', $project->projectGroup) }}">{{ $project->projectGroup->name }}</a>@else — @endif</td></tr>
                <tr><th>Order Qty</th><td>{{ $project->order_qty }}</td></tr>
                <tr><th>Start Date</th><td>{{ $project->start_date?->format('d M Y') }}</td></tr>
                <tr><th>Closed Date</th><td>{{ $project->closed_date?->format('d M Y') }}</td></tr>
            </tbody>
        </table>
    </section>
    @can('bom_items.view')
        @if (Auth::user()->canAccess('boms.view') && $project->bom)
            <div class="page-header" style="margin-top: 28px"><div><h2>Components in assigned BOM</h2></div></div>
            <section class="content-card table-wrap">
                <table>
                    <thead><tr><th>Item</th><th>Consumption per Unit</th><th>Required for Order</th></tr></thead>
                    <tbody>
                        @forelse ($project->bom->bomItems as $bomItem)
                            <tr>
                                <td>
                                    @if (Auth::user()->canAccess('items.view'))
                                        <a href="{{ route('item.show', $bomItem->item) }}">{{ $bomItem->item->name }} ({{ $bomItem->item->code }})</a>
                                    @else
                                        —
                                    @endif
                                </td>
                                <td>{{ $bomItem->consumption_per_unit }}</td>
                                <td>{{ number_format((float) $bomItem->consumption_per_unit * (float) $project->order_qty, 4) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3">No components have been added to this BOM.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </section>
        @endif
    @endcan

    @can('voucher_entries.view')
        <div class="page-header" style="margin-top: 28px"><div><h2>Voucher Entries for this Project</h2></div></div>
        <section class="content-card table-wrap">
            <table>
                <thead><tr><th>Voucher Type</th><th>Voucher Number</th><th>Party</th><th>Date</th><th>Note</th></tr></thead>
                <tbody>
                    @forelse ($project->voucherEntry as $entry)
                        <tr>
                            <td>
                                @if (Auth::user()->canAccess('voucher_types.view'))
                                    <a href="{{ route('voucher.show', $entry->voucher) }}">{{ $entry->voucher->name }}</a>
                                @else
                                    —
                                @endif
                            </td>
                            <td><a href="{{ route('voucherEntry.show', $entry) }}">{{ $entry->voucher_no }}</a></td>
                            <td>
                                @if (Auth::user()->canAccess('parties.view') && $entry->party)
                                    <a href="{{ route('party.show', $entry->party) }}">{{ $entry->party->name }}</a>
                                @else
                                    —
                                @endif
                            </td>
                            <td>{{ $entry->date }}</td>
                            <td>{{ $entry->note }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5">No voucher entries are linked to this project.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    @endcan
</x-Layout>
