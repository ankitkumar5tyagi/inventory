<x-Layout title="Voucher Items">
    <div class="page-header">
        <div><h1>Voucher Items</h1><p>Select a line item to view its complete details.</p></div>
        <div class="page-header-actions">
            @can('voucher_items.export')
                <a class="btn btn-secondary" href="{{ route('voucherItems.export') }}">Download</a>
            @endcan
            @can('voucher_items.create')
                <a class="btn" href="{{ route('voucherItem.create') }}">Add Voucher Item</a>
            @endcan
        </div>
    </div>

    <section class="content-card table-wrap">
        @can('voucher_items.delete')
            <x-bulk-delete-form id="bulk-delete-voucher-items" :action="route('bulkDelete', ['entity' => 'voucherItem'])" label="voucher items" />
        @endcan
        <table>
            <thead>
                <tr>
                    @can('voucher_items.delete')<th>Select</th>@endcan
                    <th>Voucher No</th>
                    <th>Voucher Type</th>
                    <th>Party</th>
                    <th>Item</th>
                    <th>Quantity</th>
                    <th>Rate</th>
                    <th>Received By</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($voucherItems as $voucherItem)
                    <tr onclick="window.location='{{ route('voucherItem.show', $voucherItem) }}'" style="cursor: pointer;">
                        @can('voucher_items.delete')
                            <td><x-bulk-delete-checkbox form="bulk-delete-voucher-items" :value="$voucherItem->id" :label="$voucherItem->item->name" /></td>
                        @endcan
                        <td>
                            @if (Auth::user()->canAccess('voucher_entries.view'))
                                <a href="{{ route('voucherEntry.show', $voucherItem->voucherEntry) }}">{{ $voucherItem->voucherEntry->voucher_no }}</a>
                            @else
                                —
                            @endif
                        </td>
                        <td>
                            @if (Auth::user()->canAccess('voucher_types.view'))
                                <a href="{{ route('voucher.show', $voucherItem->voucherEntry->voucher) }}">{{ $voucherItem->voucherEntry->voucher->name }}</a>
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
                        <td>
                            @if (Auth::user()->canAccess('items.view'))
                                <a href="{{ route('item.show', $voucherItem->item) }}"><strong>{{ $voucherItem->item->code }} — {{ $voucherItem->item->name }}</strong></a>
                            @else
                                —
                            @endif
                        </td>
                        <td>{{ $voucherItem->quantity }} {{ $voucherItem->uom }}</td>
                        <td>{{ $voucherItem->rate }}</td>
                        <td>
                            @if ($voucherItem->receivedBy && Auth::user()->is_admin)
                                <a href="{{ route('users.edit', $voucherItem->receivedBy) }}">{{ $voucherItem->receivedBy->name }}</a>
                            @else
                                {{ $voucherItem->receivedBy?->name ?? '—' }}
                            @endif
                        </td>
                        <td class="table-actions">
                            @can('voucher_items.edit')
                                <a class="warningbtn" href="{{ route('voucherItem.edit', $voucherItem) }}">Edit</a>
                            @endcan
                            @can('voucher_items.delete')
                                <form action="{{ route('voucherItem.destroy', $voucherItem) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button class="dangerbtn" type="submit">Delete</button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="{{ Auth::user()->canAccess('voucher_items.delete') ? 9 : 8 }}">No voucher items have been recorded yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
</x-Layout>
