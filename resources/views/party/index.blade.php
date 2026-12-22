<x-Layout>
    <div class="page-header">
        <div>
            <h1>Party Directory</h1>
            <p>Browse and manage individual parties</p>
        </div>
        <div class="page-header-actions">
            <a class="btn btn-secondary" href="{{ route('parties.export') }}">Download</a>
            <a class="btn" href="{{ route('party.create') }}">Add Party</a>
        </div>
    </div>

    @if ($parties->isEmpty())
        <section class="content-card empty-state">
            <strong>No parties found</strong>
            <p>Add a party to get started.</p>
        </section>
    @else
        <section class="directory-card-grid" aria-label="Parties">
            @foreach ($parties as $party)
                <article class="directory-card">
                    <a class="directory-card-main" href="{{ route('party.show', $party) }}">
                        <span class="directory-card-icon party-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21c.5-5 3.5-8 8-8s7.5 3 8 8"/></svg>
                        </span>
                        <span class="directory-card-copy">
                            <strong>{{ $party->name }}</strong>
                            <small>{{ $party->partyGroup->name ?? 'No party group' }}</small>
                        </span>
                        <span class="directory-card-status {{ $party->status ? 'is-active' : 'is-inactive' }}">
                            {{ $party->status ? 'Active' : 'Inactive' }}
                        </span>
                    </a>
                    <dl class="directory-card-details">
                        @if ($party->email)
                            <div><dt>Email</dt><dd>{{ $party->email }}</dd></div>
                        @endif
                        @if ($party->phone)
                            <div><dt>Phone</dt><dd>{{ $party->phone }}</dd></div>
                        @endif
                        @if ($party->company)
                            <div><dt>Company</dt><dd>{{ $party->company }}</dd></div>
                        @endif
                        @if ($party->address)
                            <div><dt>Address</dt><dd>{{ $party->address }}</dd></div>
                        @endif
                        @if ($party->pan)
                            <div><dt>PAN</dt><dd>{{ $party->pan }}</dd></div>
                        @endif
                        @if ($party->gst)
                            <div><dt>GST</dt><dd>{{ $party->gst }}</dd></div>
                        @endif
                    </dl>
                    <div class="directory-card-actions">
                        <a class="warningbtn" href="{{ route('party.edit', $party) }}">Edit</a>
                        <form action="{{ route('party.destroy', $party) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="dangerbtn" type="submit">Delete</button>
                        </form>
                    </div>
                </article>
            @endforeach
        </section>
    @endif
</x-Layout>
