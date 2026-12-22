<x-Layout title="Voucher Entries">
    <div class="page-header">
        <div><h1>Voucher Entries</h1><p>Select an entry to see its complete details and line items.</p></div>
        <a class="btn" href="{{ route('voucherEntry.create') }}">Add New Voucher</a>
    </div>
    <table>
        <thead>
            <tr>
                <th>Voucher No</th>
                <th>Voucher Type</th>
                <th>Party</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($voucherEntries as $voucherEntry)
                <tr onclick="window.location='{{ route('voucherEntry.show', $voucherEntry) }}'" style="cursor: pointer;">
                    <td><strong>{{ $voucherEntry->voucher_no }}</strong></td>
                    <td>{{ $voucherEntry->voucher->name }}</td>
                    <td>{{ $voucherEntry->party->name }}</td>
                    <td>{{ $voucherEntry->date }}</td>
                    <td class="table-actions">
                        <a class="warningbtn" href="{{ route('voucherEntry.edit', $voucherEntry) }}">Edit</a>
                        <form action="{{ route('voucherEntry.destroy', $voucherEntry) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="dangerbtn" type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">No voucher entries have been recorded yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</x-Layout>