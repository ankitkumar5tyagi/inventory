<x-Layout title="Voucher Item Details">
    <div class="page-header">
        <div>
            @can('voucher_entries.view')
                <p class="breadcrumb-link"><a href="{{ route('voucherEntry.show', $voucherItem->voucherEntry) }}">← Voucher {{ $voucherItem->voucherEntry->voucher_no }}</a></p>
            @endcan
            <h1>{{ Auth::user()->canAccess('items.view') ? $voucherItem->item->code . ' — ' . $voucherItem->item->name : 'Voucher line item' }}</h1>
            <p>Voucher line item details</p>
        </div>
        <div class="page-header-actions">
            @can('voucher_items.edit')
                <a class="btn btn-secondary" href="{{ route('voucherItem.edit', $voucherItem) }}">Edit Item</a>
            @endcan
            @can('voucher_types.view')
                <a class="btn" href="{{ route('voucher.show', $voucherItem->voucherEntry->voucher) }}">Open {{ $voucherItem->voucherEntry->voucher->name }}</a>
            @endcan
        </div>
    </div>

    <section class="content-card table-wrap">
        <table>
            <tbody>
                <tr>
                    <th>Voucher Type</th>
                    <td>
                        @can('voucher_types.view')
                            <a href="{{ route('voucher.show', $voucherItem->voucherEntry->voucher) }}">{{ $voucherItem->voucherEntry->voucher->name }} ({{ $voucherItem->voucherEntry->voucher->type }})</a>
                        @else
                            —
                        @endcan
                    </td>
                </tr>
                <tr>
                    <th>Voucher Number</th>
                    <td>
                        @can('voucher_entries.view')
                            <a href="{{ route('voucherEntry.show', $voucherItem->voucherEntry) }}">{{ $voucherItem->voucherEntry->voucher_no }}</a>
                        @else
                            —
                        @endcan
                    </td>
                </tr>
                <tr><th>Date</th><td>{{ $voucherItem->voucherEntry->date }}</td></tr>
                <tr>
                    <th>Party</th>
                    <td>
                        @if ($voucherItem->voucherEntry->party && Auth::user()->canAccess('parties.view'))
                            <a href="{{ route('party.show', $voucherItem->voucherEntry->party) }}">{{ $voucherItem->voucherEntry->party->name }}</a>
                        @else
                            —
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Project Number</th>
                    <td>
                        @if (Auth::user()->canAccess('projects.view') && $voucherItem->voucherEntry->project)
                            <a href="{{ route('project.show', $voucherItem->voucherEntry->project) }}">{{ $voucherItem->voucherEntry->project->project_number }}</a>
                        @else
                            —
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Authorized By</th>
                    <td>
                        @if ($voucherItem->voucherEntry->authorizedBy && Auth::user()->is_admin)
                            <a href="{{ route('users.edit', $voucherItem->voucherEntry->authorizedBy) }}">{{ $voucherItem->voucherEntry->authorizedBy->name }}</a>
                        @else
                            {{ $voucherItem->voucherEntry->authorizedBy?->name ?? '—' }}
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Item</th>
                    <td>
                        @can('items.view')
                            <a href="{{ route('item.show', $voucherItem->item) }}">{{ $voucherItem->item->code }} — {{ $voucherItem->item->name }}</a>
                        @else
                            —
                        @endcan
                    </td>
                </tr>
                <tr><th>Quantity</th><td>{{ $voucherItem->quantity }}</td></tr>
                <tr><th>UOM</th><td>{{ $voucherItem->uom }}</td></tr>
                <tr><th>Rate</th><td>{{ $voucherItem->rate }}</td></tr>
                <tr><th>Line Total</th><td>{{ number_format((float) $voucherItem->quantity * (float) $voucherItem->rate, 2) }}</td></tr>
                <tr>
                    <th>Received By</th>
                    <td>
                        @if ($voucherItem->receivedBy && Auth::user()->is_admin)
                            <a href="{{ route('users.edit', $voucherItem->receivedBy) }}">{{ $voucherItem->receivedBy->name }}</a>
                        @else
                            {{ $voucherItem->receivedBy?->name ?? '—' }}
                        @endif
                    </td>
                </tr>
                <tr><th>Note</th><td>{{ $voucherItem->voucherEntry->note }}</td></tr>
            </tbody>
        </table>
    </section>
</x-Layout>
