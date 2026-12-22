<x-Layout title="Party {{ $party->name }}">
    <div class="page-header">
        <div>
            <h1>{{ $party->name }}</h1>
            <p>
                Party Group:
                <a href="{{ route('partyGroup.show', $party->partyGroup) }}">{{ $party->partyGroup->name }}</a>
                ({{ $party->partyGroup->type ?? 'Unclassified' }})
            </p>
        </div>
        <a class="btn btn-secondary" href="{{ route('party.edit', $party) }}">Edit Party</a>
    </div>

    <section class="content-card table-wrap">
        <table>
            <tbody>
                <tr><th>Email</th><td>{{ $party->email }}</td></tr>
                <tr><th>Phone</th><td>{{ $party->phone }}</td></tr>
                <tr><th>Company</th><td>{{ $party->company }}</td></tr>
                <tr><th>Address</th><td>{{ $party->address }}</td></tr>
                <tr><th>PAN</th><td>{{ $party->pan }}</td></tr>
                <tr><th>GST</th><td>{{ $party->gst }}</td></tr>
            </tbody>
        </table>
    </section>

    <div class="page-header" style="margin-top: 28px"><div><h2>Projects</h2></div></div>
    <section class="content-card table-wrap">
        <table>
            <thead><tr><th>Project Number</th><th>BOM</th><th>Order Qty</th><th>Status</th></tr></thead>
            <tbody>
                @forelse ($party->projects as $project)
                    <tr>
                        <td><a href="{{ route('project.show', $project) }}">{{ $project->project_number }}</a></td>
                        <td><a href="{{ route('bom.show', $project->bom) }}">{{ $project->bom_number }}</a></td>
                        <td>{{ $project->order_qty }}</td>
                        <td>{{ $project->status }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4">No projects are linked to this party.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>

    <div class="page-header" style="margin-top: 28px"><div><h2>Voucher Entries</h2></div></div>
    <section class="content-card table-wrap">
        <table>
            <thead><tr><th>Voucher Type</th><th>Voucher Number</th><th>Date</th><th>Note</th></tr></thead>
            <tbody>
                @forelse ($party->voucherEntry as $entry)
                    <tr>
                        <td><a href="{{ route('voucher.show', $entry->voucher) }}">{{ $entry->voucher->name }}</a></td>
                        <td><a href="{{ route('voucherEntry.show', $entry) }}">{{ $entry->voucher_no }}</a></td>
                        <td>{{ $entry->date }}</td>
                        <td>{{ $entry->note }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4">No voucher entries are linked to this party.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
</x-Layout>
