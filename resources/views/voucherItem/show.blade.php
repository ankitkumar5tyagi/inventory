<x-Layout title="Voucher Item Details">
    <div class="page-header">
        <div>
            <p class="breadcrumb-link"><a href="{{ route('voucherEntry.show', $voucherItem->voucherEntry) }}">← Voucher {{ $voucherItem->voucherEntry->voucher_no }}</a></p>
            <h1>{{ $voucherItem->item->code }} — {{ $voucherItem->item->name }}</h1>
            <p>Voucher line item details</p>
        </div>
        <div class="page-header-actions">
            <a class="btn btn-secondary" href="{{ route('voucherItem.edit', $voucherItem) }}">Edit Item</a>
            <a class="btn" href="{{ route('voucher.show', $voucherItem->voucherEntry->voucher) }}">Open {{ $voucherItem->voucherEntry->voucher->name }}</a>
        </div>
    </div>

    <section class="content-card table-wrap">
        <table>
            <tbody>
                <tr>
                    <th>Voucher Type</th>
                    <td><a href="{{ route('voucher.show', $voucherItem->voucherEntry->voucher) }}">{{ $voucherItem->voucherEntry->voucher->name }} ({{ $voucherItem->voucherEntry->voucher->type }})</a></td>
                </tr>
                <tr>
                    <th>Voucher Number</th>
                    <td><a href="{{ route('voucherEntry.show', $voucherItem->voucherEntry) }}">{{ $voucherItem->voucherEntry->voucher_no }}</a></td>
                </tr>
                <tr><th>Date</th><td>{{ $voucherItem->voucherEntry->date }}</td></tr>
                <tr>
                    <th>Party</th>
                    <td>
                        @if ($voucherItem->voucherEntry->party)
                            <a href="{{ route('party.show', $voucherItem->voucherEntry->party) }}">{{ $voucherItem->voucherEntry->party->name }}</a>
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Item</th>
                    <td><a href="{{ route('item.show', $voucherItem->item) }}">{{ $voucherItem->item->code }} — {{ $voucherItem->item->name }}</a></td>
                </tr>
                <tr><th>Quantity</th><td>{{ $voucherItem->quantity }}</td></tr>
                <tr><th>UOM</th><td>{{ $voucherItem->uom }}</td></tr>
                <tr><th>Rate</th><td>{{ $voucherItem->rate }}</td></tr>
                <tr><th>Line Total</th><td>{{ number_format((float) $voucherItem->quantity * (float) $voucherItem->rate, 2) }}</td></tr>
                <tr><th>Note</th><td>{{ $voucherItem->voucherEntry->note }}</td></tr>
            </tbody>
        </table>
    </section>
</x-Layout>
