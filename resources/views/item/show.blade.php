<x-Layout>
    <div class="page-header">
        <div><h1>{{ $item->code }} — {{ $item->name }}</h1><p>Available Stock: {{ $availableQty }}</p></div>
        <a class="btn btn-secondary" href="{{ route('item.edit', $item) }}">Edit Item</a>
    </div>
    <section class="content-card table-wrap">
        <table>
            <tbody>
                <tr><th>Description</th><td>{{ $item->description }}</td></tr>
                <tr><th>Opening Quantity</th><td>{{ $item->opening }}</td></tr>
                <tr><th>Category</th><td><a href="{{ route('category.show', $item->category) }}">{{ $item->category->name }}</a></td></tr>
                <tr><th>UOM</th><td><a href="{{ route('uom.show', $item->uom) }}">{{ $item->uom->name }}</a></td></tr>
                <tr><th>Group</th><td><a href="{{ route('group.show', $item->group) }}">{{ $item->group->name }}</a></td></tr>
                <tr><th>Godown</th><td><a href="{{ route('godown.show', $item->godown) }}">{{ $item->godown->name }}</a></td></tr>
                <tr><th>Location</th><td>{{ $item->location }}</td></tr>
                <tr><th>Status</th><td>{{ $item->status ? 'Active' : 'Inactive' }}</td></tr>
                <tr><th>Main Supplier</th><td>@if ($item->mainSupplier)<a href="{{ route('party.show', $item->mainSupplier) }}">{{ $item->mainSupplier->name }}</a>@endif</td></tr>
                <tr><th>Purchase Price</th><td>{{ $item->purchase_price }}</td></tr>
                <tr><th>Minimum Stock Level</th><td>{{ $item->minimum_level }}</td></tr>
                <tr><th>Sales Price</th><td>{{ $item->sales_price }}</td></tr>
                <tr><th>Physical Stock Verified On</th><td>{{ $item->physical_stock_verified_on?->format('d M Y') }}</td></tr>
                <tr><th>GST Rate</th><td>{{ $item->gst_rate }}%</td></tr>
                <tr><th>HSN Number</th><td>{{ $item->hsn_number }}</td></tr>
            </tbody>
        </table>
    </section>

    <div class="page-header" style="margin-top: 28px"><div><h2>BOMs containing this item</h2></div></div>
    <section class="content-card table-wrap">
        <table>
            <thead><tr><th>BOM Number</th><th>FG Name</th><th>Consumption per Unit</th></tr></thead>
            <tbody>
                @forelse ($item->bomItems as $bomItem)
                    <tr>
                        <td><a href="{{ route('bom.show', $bomItem->bom) }}">{{ $bomItem->bom_number }}</a></td>
                        <td>{{ $bomItem->bom->fg_name }}</td>
                        <td>{{ $bomItem->consumption_per_unit }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3">This item is not used in any BOM.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>

    <div class="page-header" style="margin-top: 28px"><div><h2>Voucher Transactions</h2></div></div>
    <section class="content-card table-wrap">
        <table>
            <thead><tr><th>Voucher Type</th><th>Voucher Number</th><th>Date</th><th>Quantity</th><th>UOM</th><th>Rate</th></tr></thead>
            <tbody>
                @forelse ($item->voucherItem as $voucherItem)
                    <tr>
                        <td><a href="{{ route('voucher.show', $voucherItem->voucherEntry->voucher) }}">{{ $voucherItem->voucherEntry->voucher->name }}</a></td>
                        <td><a href="{{ route('voucherEntry.show', $voucherItem->voucherEntry) }}">{{ $voucherItem->voucherEntry->voucher_no }}</a></td>
                        <td>{{ $voucherItem->voucherEntry->date }}</td>
                        <td>{{ $voucherItem->quantity }}</td>
                        <td>{{ $voucherItem->uom }}</td>
                        <td>{{ $voucherItem->rate }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6">No voucher transactions are linked to this item.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
</x-Layout>