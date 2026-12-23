<x-Layout>
    <div class="page-header">
        <div>
            <h1>Parties</h1>
            <p>Browse customers, suppliers, and other party groups</p>
        </div>
    </div>

    @if ($partyGroups->isEmpty())
        <section class="content-card empty-state">
            @if ($selectedType === 'all')
                <strong>No party groups found</strong>
                <p>Create a party group to start organizing your business contacts.</p>
            @else
                <strong>No groups in this type</strong>
                <p>Select another type or show all groups.</p>
            @endif

            <a href="{{ route('partyGroup.create') }}" class="btn btn-primary">Add Party Group</a>
        </section>
    @else
        <nav class="party-group-type-filter" aria-label="Filter party groups by type">
            <a class="{{ $selectedType === 'all' ? 'active' : '' }}" href="{{ route('partyGroup.index') }}">
                All Groups <span>{{ $groupTypes->sum('party_groups_count') }}</span>
            </a>
            @foreach ($groupTypes as $groupType)
                @php($filterType = $groupType->type ?? 'unclassified')
                <a class="{{ $selectedType === $filterType ? 'active' : '' }}" href="{{ route('partyGroup.index', ['type' => $filterType]) }}">
                    {{ $groupType->type ?? 'Unclassified' }} <span>{{ $groupType->party_groups_count }}</span>
                </a>
            @endforeach
            <a href="{{ route('partyGroup.create') }}" class="btn btn-primary">Add Party Group</a>
        </nav>
        

        @can('party_groups.delete')
            <x-bulk-delete-form id="bulk-delete-party-groups" :action="route('bulkDelete', ['entity' => 'partyGroup'])" label="party groups" />
        @endcan
        <section class="directory-card-grid" aria-label="Party groups">
            @foreach ($partyGroups as $partyGroup)
                <article class="directory-card">
                    <a class="directory-card-main" href="{{ route('partyGroup.show', $partyGroup) }}">
                        <span class="directory-card-icon party-group-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="4"/><path d="M2 21c.5-5 3.5-8 7-8s6.5 3 7 8M16 5c3 0 5 2 5 5M17 13c3 0 5 2 5 5"/></svg>
                        </span>
                        <span class="directory-card-copy">
                            <strong>{{ $partyGroup->name }}</strong>
                            <small>{{ $partyGroup->type ?? 'Unclassified' }}</small>
                        </span>
                        <svg class="directory-card-arrow" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
                    </a>
                    <div class="directory-card-actions">
                        @can('party_groups.delete')
                            <x-bulk-delete-checkbox form="bulk-delete-party-groups" :value="$partyGroup->id" :label="$partyGroup->name" />
                        @endcan
                        @can('party_groups.edit')
                            <a class="warningbtn" href="{{ route('partyGroup.edit', $partyGroup) }}">Edit</a>
                        @endcan
                        @can('party_groups.delete')
                            <form action="{{ route('partyGroup.destroy', $partyGroup) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="dangerbtn" type="submit">Delete</button>
                            </form>
                        @endcan
                    </div>
                </article>
            @endforeach
        </section>
    @endif
</x-Layout>
