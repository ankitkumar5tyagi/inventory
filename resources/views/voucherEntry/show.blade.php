<x-Layout title="Voucher Entry {{ $voucherEntry->voucher_no }}">
    <div class="page-header">
        <div>
            @can('voucher_types.view')
                <p class="breadcrumb-link"><a href="{{ route('voucher.show', $voucherEntry->voucher) }}">← {{ $voucherEntry->voucher->name }}</a></p>
            @endcan
            <h1>{{ $voucherEntry->voucher_no }}</h1>
            <p>{{ Auth::user()->canAccess('voucher_types.view') ? $voucherEntry->voucher->name . ' · ' : '' }}{{ $voucherEntry->date }}</p>
        </div>
        <div class="page-header-actions">
            @can('voucher_entries.edit')
                <a class="btn btn-secondary" href="{{ route('voucherEntry.edit', $voucherEntry) }}">Edit Entry</a>
            @endcan
            @can('voucher_items.create')
                <a class="btn" href="{{ route('voucherItem.create', ['voucher_entry_id' => $voucherEntry->id]) }}">Add Voucher Item</a>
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
                            <a href="{{ route('voucher.show', $voucherEntry->voucher) }}">{{ $voucherEntry->voucher->name }} ({{ $voucherEntry->voucher->type }})</a>
                        @else
                            —
                        @endcan
                    </td>
                </tr>
                <tr><th>Date</th><td>{{ $voucherEntry->date }}</td></tr>
                <tr>
                    <th>Party</th>
                    <td>
                        @if ($voucherEntry->party && Auth::user()->canAccess('parties.view'))
                            <a href="{{ route('party.show', $voucherEntry->party) }}">{{ $voucherEntry->party->name }}</a>
                        @else
                            —
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Authorized By</th>
                    <td>
                        @if ($voucherEntry->authorizedBy && Auth::user()->is_admin)
                            <a href="{{ route('users.edit', $voucherEntry->authorizedBy) }}">{{ $voucherEntry->authorizedBy->name }}</a>
                        @else
                            {{ $voucherEntry->authorizedBy?->name ?? '—' }}
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Project Number</th>
                    <td>
                        @if (Auth::user()->canAccess('projects.view') && $voucherEntry->project)
                            <a href="{{ route('project.show', $voucherEntry->project) }}">{{ $voucherEntry->project->project_number }}</a>
                        @else
                            —
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Created By</th>
                    <td>
                        @if ($voucherEntry->user && Auth::user()->is_admin)
                            <a href="{{ route('users.edit', $voucherEntry->user) }}">{{ $voucherEntry->user->name }}</a>
                        @else
                            {{ $voucherEntry->user?->name ?? '—' }}
                        @endif
                    </td>
                </tr>
                <tr><th>Note</th><td>{{ $voucherEntry->note }}</td></tr>
            </tbody>
        </table>
    </section>

    @can('voucher_items.view')
        <div class="table-toolbar" style="margin-top: 24px">
            <h2>Voucher Items</h2>
            <span>{{ $voucherEntry->voucherItem->count() }} line items</span>
        </div>
        <section class="content-card table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Quantity</th>
                        <th>Rate</th>
                        <th>Received By</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($voucherEntry->voucherItem as $voucherItem)
                        <tr onclick="window.location='{{ route('voucherItem.show', $voucherItem) }}'" style="cursor: pointer;">
                            <td>
                                @if (Auth::user()->canAccess('items.view'))
                                    <a href="{{ route('item.show', $voucherItem->item) }}">{{ $voucherItem->item->code }} — {{ $voucherItem->item->name }}</a>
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
                        <tr><td colspan="5">No items have been added to this voucher entry.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    @endcan
</x-Layout>
