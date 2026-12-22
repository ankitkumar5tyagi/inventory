<x-Layout title="Party {{ $party->name }}">
    <div class="page-header">
        <div>
            <h1>{{ $party->name }}</h1>
            @can('party_groups.view')
                <p>
                    Party Group:
                    <a href="{{ route('partyGroup.show', $party->partyGroup) }}">{{ $party->partyGroup->name }}</a>
                    ({{ $party->partyGroup->type ?? 'Unclassified' }})
                </p>
            @endcan
        </div>
        @can('parties.edit')
            <a class="btn btn-secondary" href="{{ route('party.edit', $party) }}">Edit Party</a>
        @endcan
    </div>

    <section class="content-card table-wrap">
        <table>
            <tbody>
                <tr><th>Email</th><td>{{ $party->email }}</td></tr>
                <tr><th>Phone</th><td>{{ $party->phone }}</td></tr>
                <tr><th>Company</th><td>{{ $party->company }}</td></tr>
                <tr><th>Address</th><td>{{ $party->address }}</td></tr>
                <tr><th>PAN</th><td>{{ $party->pan }}</td></tr>
                <tr><th>GST</th><td>{{ $party->gst }}</td></tr>
            </tbody>
        </table>
    </section>

    @can('items.view')
        <div class="page-header" style="margin-top: 28px"><div><h2>Items supplied by this party</h2></div></div>
        <section class="content-card table-wrap">
            <table>
                <thead><tr><th>Code</th><th>Item</th><th>Category</th><th>UOM</th></tr></thead>
                <tbody>
                    @forelse ($party->suppliedItems as $item)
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
                        <tr><td colspan="4">No items list this party as their main supplier.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    @endcan

    @can('projects.view')
        <div class="page-header" style="margin-top: 28px"><div><h2>Projects</h2></div></div>
        <section class="content-card table-wrap">
            <table>
                <thead><tr><th>Project Number</th><th>BOM</th><th>Project Group</th><th>Order Qty</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse ($party->projects as $project)
                        <tr>
                            <td><a href="{{ route('project.show', $project) }}">{{ $project->project_number }}</a></td>
                            <td>
                                @if (Auth::user()->canAccess('boms.view') && $project->bom)
                                    <a href="{{ route('bom.show', $project->bom) }}">{{ $project->bom->bom_number }}</a>
                                @else
                                    —
                                @endif
                            </td>
                            <td>
                                @if (Auth::user()->canAccess('project_groups.view') && $project->projectGroup)
                                    <a href="{{ route('projectGroup.show', $project->projectGroup) }}">{{ $project->projectGroup->name }}</a>
                                @else
                                    —
                                @endif
                            </td>
                            <td>{{ $project->order_qty }}</td>
                            <td>{{ $project->status }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5">No projects are linked to this party.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    @endcan

    @can('voucher_entries.view')
        <div class="page-header" style="margin-top: 28px"><div><h2>Voucher Entries</h2></div></div>
        <section class="content-card table-wrap">
            <table>
                <thead><tr><th>Voucher Type</th><th>Voucher Number</th><th>Date</th><th>Note</th></tr></thead>
                <tbody>
                    @forelse ($party->voucherEntry as $entry)
                        <tr>
                            <td>
                                @if (Auth::user()->canAccess('voucher_types.view'))
                                    <a href="{{ route('voucher.show', $entry->voucher) }}">{{ $entry->voucher->name }}</a>
                                @else
                                    —
                                @endif
                            </td>
                            <td>
                                @if (Auth::user()->canAccess('voucher_entries.view'))
                                    <a href="{{ route('voucherEntry.show', $entry) }}">{{ $entry->voucher_no }}</a>
                                @else
                                    —
                                @endif
                            </td>
                            <td>{{ $entry->date }}</td>
                            <td>{{ $entry->note }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4">No voucher entries are linked to this party.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    @endcan
</x-Layout>
