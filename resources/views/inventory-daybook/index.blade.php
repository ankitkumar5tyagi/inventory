<x-Layout title="Inventory Daybook">
    <div class="page-header">
        <div>
            <h1>Inventory Daybook</h1>
            <p>Every voucher item movement, in date order. Running balances include each item's opening stock.</p>
        </div>
        <div class="page-header-actions">
            @can('voucher_items.export')
                <a class="btn btn-secondary" href="{{ route('inventoryDaybook.export', request()->query()) }}">Download</a>
            @endcan
            <span class="status-pill">{{ number_format($voucherItems->total()) }} item movements</span>
        </div>
    </div>

    <section class="content-card daybook-filter-card">
        <form class="daybook-filter-form" method="GET" action="{{ route('inventoryDaybook.index') }}">
            <label>
                <span>Search {{ $canViewItems ? 'voucher or item' : 'voucher number' }}</span>
                <input type="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="{{ $canViewItems ? 'Voucher no., item code, or name' : 'Voucher number' }}">
            </label>
            <label>
                <span>From date</span>
                <input type="date" name="date_from" value="{{ $filters['date_from'] ?? '' }}">
            </label>
            <label>
                <span>To date</span>
                <input type="date" name="date_to" value="{{ $filters['date_to'] ?? '' }}">
            </label>
            <label>
                <span>Direction</span>
                <select name="direction">
                    <option value="">All directions</option>
                    <option value="Inbound" @selected(($filters['direction'] ?? '') === 'Inbound')>Inbound</option>
                    <option value="Outbound" @selected(($filters['direction'] ?? '') === 'Outbound')>Outbound</option>
                </select>
            </label>
            @if ($canViewItems)
                <label>
                    <span>Item</span>
                    <select name="item_id">
                        <option value="">All items</option>
                        @foreach ($items as $item)
                            <option value="{{ $item->id }}" @selected(($filters['item_id'] ?? '') == $item->id)>{{ $item->code }} — {{ $item->name }}</option>
                        @endforeach
                    </select>
                </label>
            @endif
            @if ($canViewParties)
                <label>
                    <span>Party</span>
                    <select name="party_id">
                        <option value="">All parties</option>
                        @foreach ($parties as $party)
                            <option value="{{ $party->id }}" @selected(($filters['party_id'] ?? '') == $party->id)>{{ $party->name }}</option>
                        @endforeach
                    </select>
                </label>
            @endif
            <div class="daybook-filter-actions">
                <button class="btn" type="submit">Filter</button>
                <a class="btn btn-secondary" href="{{ route('inventoryDaybook.index') }}">Reset</a>
            </div>
        </form>
    </section>

    <section class="content-card">
        <div class="table-toolbar">
            <h2>Stock movements</h2>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Direction</th>
                        <th>Voucher No.</th>
                        <th>Party</th>
                        <th>Item</th>
                        <th>In Qty</th>
                        <th>Out Qty</th>
                        <th>Balance</th>
                        <th>Received By</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($voucherItems as $voucherItem)
                        @php($entry = $voucherItem->voucherEntry)
                        @php($isInbound = $entry->voucher->type === 'Inbound')
                        <tr>
                            <td>{{ \Illuminate\Support\Carbon::parse($entry->date)->format('d M Y') }}</td>
                            <td>
                                @if (Auth::user()->canAccess('voucher_types.view'))
                                    <a href="{{ route('voucher.show', $entry->voucher) }}">{{ $entry->voucher->type }}</a>
                                @else
                                    {{ $isInbound ? 'Inbound' : 'Outbound' }}
                                @endif
                            </td>
                            <td>
                                @if (Auth::user()->canAccess('voucher_entries.view'))
                                    <a href="{{ route('voucherEntry.show', $entry) }}">{{ $entry->voucher_no }}</a>
                                @else
                                    —
                                @endif
                            </td>
                            <td>
                                @if (Auth::user()->canAccess('parties.view') && $entry->party)
                                    <a href="{{ route('party.show', $entry->party) }}">{{ $entry->party->Company }}</a>
                                @else
                                    —
                                @endif
                            </td>
                            <td>
                                @if (Auth::user()->canAccess('items.view'))
                                    <a href="{{ route('item.show', $voucherItem->item) }}"><strong>{{ $voucherItem->item->code }}</strong> — {{ $voucherItem->item->name }}</a>
                                @else
                                    —
                                @endif
                            </td>
                            <td>{{ $isInbound ? number_format((float) $voucherItem->quantity, 2) . ' ' . $voucherItem->uom : '—' }}</td>
                            <td>{{ $isInbound ? '—' : number_format((float) $voucherItem->quantity, 2) . ' ' . $voucherItem->uom }}</td>
                            <td><strong>{{ number_format((float) $voucherItem->running_balance, 2) }} {{ $voucherItem->uom }}</strong></td>
                            <td>
                                @if ($voucherItem->receivedBy && Auth::user()->is_admin)
                                    <a href="{{ route('users.edit', $voucherItem->receivedBy) }}">{{ $voucherItem->receivedBy->name }}</a>
                                @else
                                    {{ $voucherItem->receivedBy?->name ?? '—' }}
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9">
                                @if (collect($filters)->filter(fn ($value) => filled($value))->isNotEmpty())
                                    No movements match the selected filters.
                                @else
                                    No voucher item movements have been recorded yet.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($voucherItems->hasPages())
            <div class="table-toolbar">{{ $voucherItems->links() }}</div>
        @endif
    </section>
</x-Layout>
