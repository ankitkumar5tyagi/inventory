<x-Layout>
    <div class="page-header">
        <div><h1>{{ $item->code }} — {{ $item->name }}</h1><p>Available Stock: {{ $availableQty }}</p></div>
        @can('items.edit')
            <a class="btn btn-secondary" href="{{ route('item.edit', $item) }}">Edit Item</a>
        @endcan
    </div>
    <section class="content-card table-wrap">
        <table>
            <tbody>
                <tr><th>Description</th><td>{{ $item->description }}</td></tr>
                <tr><th>Opening Quantity</th><td>{{ $item->opening }}</td></tr>
                <tr><th>Category</th><td>@if (Auth::user()->canAccess('categories.view'))<a href="{{ route('category.show', $item->category) }}">{{ $item->category->name }}</a>@else — @endif</td></tr>
                <tr><th>UOM</th><td>@if (Auth::user()->canAccess('units.view'))<a href="{{ route('uom.show', $item->uom) }}">{{ $item->uom->name }}</a>@else — @endif</td></tr>
                <tr><th>Group</th><td>@if (Auth::user()->canAccess('groups.view'))<a href="{{ route('group.show', $item->group) }}">{{ $item->group->name }}</a>@else — @endif</td></tr>
                <tr><th>Godown</th><td>@if (Auth::user()->canAccess('godowns.view'))<a href="{{ route('godown.show', $item->godown) }}">{{ $item->godown->name }}</a>@else — @endif</td></tr>
                <tr><th>Location</th><td>{{ $item->location }}</td></tr>
                <tr><th>Status</th><td>{{ $item->status ? 'Active' : 'Inactive' }}</td></tr>
                <tr><th>Main Supplier</th><td>@if ($item->mainSupplier && Auth::user()->canAccess('parties.view'))<a href="{{ route('party.show', $item->mainSupplier) }}">{{ $item->mainSupplier->name }}</a>@endif</td></tr>
                <tr><th>Purchase Price</th><td>{{ $item->purchase_price }}</td></tr>
                <tr><th>Minimum Stock Level</th><td>{{ $item->minimum_level }}</td></tr>
                <tr><th>Sales Price</th><td>{{ $item->sales_price }}</td></tr>
                <tr><th>Physical Stock Verified On</th><td>{{ $item->physical_stock_verified_on?->format('d M Y') }}</td></tr>
                <tr><th>GST Rate</th><td>{{ $item->gst_rate }}%</td></tr>
                <tr><th>HSN Number</th><td>{{ $item->hsn_number }}</td></tr>
                <tr>
                    <th>Created By</th>
                    <td>
                        @if ($item->user && Auth::user()->is_admin)
                            <a href="{{ route('users.edit', $item->user) }}">{{ $item->user->name }}</a>
                        @else
                            {{ $item->user?->name ?? '—' }}
                        @endif
                    </td>
                </tr>
            </tbody>
        </table>
    </section>

    @can('bom_items.view')
        <div class="page-header" style="margin-top: 28px"><div><h2>BOMs containing this item</h2></div></div>
        <section class="content-card table-wrap">
            <table>
                <thead><tr><th>BOM Number</th><th>FG Name</th><th>Consumption per Unit</th></tr></thead>
                <tbody>
                    @forelse ($item->bomItems as $bomItem)
                        <tr>
                            <td>
                                @if (Auth::user()->canAccess('boms.view'))
                                    <a href="{{ route('bom.show', $bomItem->bom) }}">{{ $bomItem->bom->bom_number }}</a>
                                @else
                                    —
                                @endif
                            </td>
                            <td>
                                @if (Auth::user()->canAccess('boms.view'))
                                    <a href="{{ route('bom.show', $bomItem->bom) }}">{{ $bomItem->bom->fg_name }}</a>
                                @else
                                    —
                                @endif
                            </td>
                            <td>{{ $bomItem->consumption_per_unit }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3">This item is not used in any BOM.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    @endcan

    @can('voucher_items.view')
        <div class="page-header" style="margin-top: 28px"><div><h2>Voucher Transactions</h2></div></div>
        <section class="content-card table-wrap">
            <table>
                <thead><tr><th>Voucher Type</th><th>Voucher Number</th><th>Party</th><th>Date</th><th>Quantity</th><th>UOM</th><th>Rate</th><th>Received By</th><th>Authorized By</th><th>Project</th></tr></thead>
                <tbody>
                    @forelse ($item->voucherItem as $voucherItem)
                        <tr>
                            <td>
                                @if (Auth::user()->canAccess('voucher_types.view'))
                                    <a href="{{ route('voucher.show', $voucherItem->voucherEntry->voucher) }}">{{ $voucherItem->voucherEntry->voucher->name }}</a>
                                @else
                                    —
                                @endif
                            </td>
                            <td>
                                @if (Auth::user()->canAccess('voucher_entries.view'))
                                    <a href="{{ route('voucherEntry.show', $voucherItem->voucherEntry) }}">{{ $voucherItem->voucherEntry->voucher_no }}</a>
                                @else
                                    —
                                @endif
                            </td>
                            <td>
                                @if (Auth::user()->canAccess('parties.view') && $voucherItem->voucherEntry->party)
                                    <a href="{{ route('party.show', $voucherItem->voucherEntry->party) }}">{{ $voucherItem->voucherEntry->party->name }}</a>
                                @else
                                    —
                                @endif
                            </td>
                            <td>{{ $voucherItem->voucherEntry->date }}</td>
                            <td>{{ $voucherItem->quantity }}</td>
                            <td>{{ $voucherItem->uom }}</td>
                            <td>{{ $voucherItem->rate }}</td>
                            <td>{{ $voucherItem->receivedBy->name ?? '—' }}</td>
                            <td>{{ $voucherItem->voucherEntry->authorizedBy->name ?? '—' }}</td>
                            <td>{{ $voucherItem->voucherEntry->project->project_number ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="10">No voucher transactions are linked to this item.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    @endcan
</x-Layout>