<x-Layout title="Voucher Entry {{ $voucherEntry->voucher_no }}">
    <div class="page-header">
        <div>
            <p class="breadcrumb-link"><a href="{{ route('voucher.show', $voucherEntry->voucher) }}">← {{ $voucherEntry->voucher->name }}</a></p>
            <h1>{{ $voucherEntry->voucher_no }}</h1>
            <p>{{ $voucherEntry->voucher->name }} · {{ $voucherEntry->date }}</p>
        </div>
        <div class="page-header-actions">
            <a class="btn btn-secondary" href="{{ route('voucherEntry.edit', $voucherEntry) }}">Edit Entry</a>
            <a class="btn" href="{{ route('voucherItem.create') }}">Add Voucher Item</a>
        </div>
    </div>

    <section class="content-card table-wrap">
        <table>
            <tbody>
                <tr>
                    <th>Voucher Type</th>
                    <td><a href="{{ route('voucher.show', $voucherEntry->voucher) }}">{{ $voucherEntry->voucher->name }} ({{ $voucherEntry->voucher->type }})</a></td>
                </tr>
                <tr><th>Date</th><td>{{ $voucherEntry->date }}</td></tr>
                <tr>
                    <th>Party</th>
                    <td>
                        @if ($voucherEntry->party)
                            <a href="{{ route('party.show', $voucherEntry->party) }}">{{ $voucherEntry->party->name }}</a>
                        @endif
                    </td>
                </tr>
                <tr><th>Note</th><td>{{ $voucherEntry->note }}</td></tr>
            </tbody>
        </table>
    </section>

    <div class="table-toolbar" style="margin-top: 24px">
        <h2>Voucher Items</h2>
        <span>{{ $voucherEntry->voucherItem->count() }} line items</span>
    </div>
    <section class="content-card table-wrap">
        <table>
            <thead>
                <tr><th>Item</th><th>Quantity</th><th>Rate</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse ($voucherEntry->voucherItem as $voucherItem)
                    <tr onclick="window.location='{{ route('voucherItem.show', $voucherItem) }}'" style="cursor: pointer;">
                        <td>{{ $voucherItem->item->code }} — {{ $voucherItem->item->name }}</td>
                        <td>{{ $voucherItem->quantity }} {{ $voucherItem->uom }}</td>
                        <td>{{ $voucherItem->rate }}</td>
                        <td class="table-actions">
                            <a class="warningbtn" href="{{ route('voucherItem.edit', $voucherItem) }}">Edit</a>
                            <form action="{{ route('voucherItem.destroy', $voucherItem) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="dangerbtn" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4">No items have been added to this voucher entry.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
</x-Layout>
