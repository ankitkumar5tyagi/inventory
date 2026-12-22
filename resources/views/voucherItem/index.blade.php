<x-Layout title="Voucher Items">
    <div class="page-header">
        <div><h1>Voucher Items</h1><p>Select a line item to view its complete details.</p></div>
        <div class="page-header-actions">
            <a class="btn btn-secondary" href="{{ route('voucherItems.export') }}">Download</a>
            <a class="btn" href="{{ route('voucherItem.create') }}">Add Voucher Item</a>
        </div>
    </div>

    <section class="content-card table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Voucher No</th>
                    <th>Item</th>
                    <th>Quantity</th>
                    <th>Rate</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($voucherItems as $voucherItem)
                    <tr onclick="window.location='{{ route('voucherItem.show', $voucherItem) }}'" style="cursor: pointer;">
                        <td>{{ $voucherItem->voucherEntry->voucher_no }}</td>
                        <td><strong>{{ $voucherItem->item->code }} — {{ $voucherItem->item->name }}</strong></td>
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
                    <tr><td colspan="5">No voucher items have been recorded yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
</x-Layout>
