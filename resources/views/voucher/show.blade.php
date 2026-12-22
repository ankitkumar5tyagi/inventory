<x-Layout title="Voucher {{ $voucher->name }}">
    <div class="page-header">
        <div>
            <p class="breadcrumb-link"><a href="{{ route('voucher.index', ['group' => $voucher->type]) }}">← {{ $voucher->type }} vouchers</a></p>
            <h1>{{ $voucher->name }}</h1>
            <p>Voucher details and related entries</p>
        </div>
        <a class="btn" href="{{ route('addVoucherEntry', ['voucher' => $voucher->id]) }}">Add New {{ $voucher->name }}</a>
    </div>

    <section class="voucher-detail-summary" aria-label="Voucher details">
        <div><span>Voucher</span><strong>{{ $voucher->name }}</strong></div>
        <div><span>Group</span><strong>{{ $voucher->type }}</strong></div>
        <div><span>Related entries</span><strong>{{ $voucher->voucher_entry_count }}</strong></div>
    </section>

    <div class="table-toolbar voucher-entries-toolbar">
        <h2>Voucher Entries</h2>
        <span>{{ $voucher->voucher_entry_count }} {{ \Illuminate\Support\Str::plural('entry', $voucher->voucher_entry_count) }}</span>
    </div>
    <section class="content-card table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Voucher No</th>
                    <th>Party</th>
                    <th>Note</th>
                    <th>Edit</th>
                    <th>Delete</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($voucher->voucherEntry as $voucherEntry)
                    <tr onclick="window.location='{{ route('voucherEntry.show', $voucherEntry) }}'" style="cursor: pointer;">
                        <td>{{ $voucherEntry->date }}</td>
                        <td><a href="{{ route('voucherEntry.show', $voucherEntry) }}">{{ $voucherEntry->voucher_no }}</a></td>
                        <td>
                            @if ($voucherEntry->party)
                                <a href="{{ route('party.show', $voucherEntry->party) }}">{{ $voucherEntry->party->name }}</a>
                            @else
                                —
                            @endif
                        </td>
                        <td>{{ $voucherEntry->note }}</td>
                        <td><a class="warningbtn" href="{{ route('voucherEntry.edit', $voucherEntry) }}">Edit</a></td>
                        <td>
                            <form action="{{ route('voucherEntry.destroy', $voucherEntry) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="dangerbtn" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6">No entries have been recorded for this voucher yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
</x-Layout>