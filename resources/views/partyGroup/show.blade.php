<x-Layout>
    <div class="page-header">
        <div>
            <p class="breadcrumb-link"><a href="{{ route('partyGroup.index') }}">Parties</a> / {{ $partyGroup->name }}</p>
            <h1>{{ $partyGroup->name }}</h1>
            <p>{{ $partyGroup->type ?? 'Unclassified' }} · {{ $partyGroup->party->count() }} {{ \Illuminate\Support\Str::plural('party', $partyGroup->party->count()) }}</p>
        </div>
        @can('parties.create')
            <a class="btn" href="{{ route('addParty', ['partyGroup' => $partyGroup->id]) }}">Add Party</a>
        @endcan
    </div>

    @can('parties.view')
        <section class="content-card table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Company</th>
                        <th>Address</th>
                        <th>PAN</th>
                        <th>GST</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($partyGroup->party as $party)
                        <tr>
                            <td><a href="{{ route('party.show', $party) }}"><strong>{{ $party->name }}</strong></a></td>
                            <td>{{ $party->email ?? '—' }}</td>
                            <td>{{ $party->phone ?? '—' }}</td>
                            <td>{{ $party->company ?? '—' }}</td>
                            <td>{{ $party->address ?? '—' }}</td>
                            <td>{{ $party->pan ?? '—' }}</td>
                            <td>{{ $party->gst ?? '—' }}</td>
                            <td>{{ $party->status ? 'Active' : 'Inactive' }}</td>
                            <td class="table-actions">
                                @can('parties.edit')
                                    <a class="warningbtn" href="{{ route('party.edit', $party) }}">Edit</a>
                                @endcan
                                @can('parties.delete')
                                    <form action="{{ route('party.destroy', $party) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button class="dangerbtn" type="submit">Delete</button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="9">No parties in this group yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    @endcan
</x-Layout>