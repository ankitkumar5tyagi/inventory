<x-Layout>
    <div class="page-header">
        <div>
            <h1>Groups</h1>
            <p>Browse and manage item groups</p>
        </div>
        @can('groups.create')
            <a class="btn" href="{{ route('group.create') }}">Add Group</a>
        @endcan
    </div>

    @if ($groups->isEmpty())
        <section class="content-card empty-state">
            <strong>No groups found</strong>
            <p>Create a group to organize your items.</p>
        </section>
    @else
        @can('groups.delete')
            <x-bulk-delete-form id="bulk-delete-groups" :action="route('bulkDelete', ['entity' => 'group'])" label="groups" />
        @endcan
        <section class="directory-card-grid" aria-label="Groups">
            @foreach ($groups as $group)
                <article class="directory-card">
                    <a class="directory-card-main" href="{{ route('group.show', $group) }}">
                        <span class="directory-card-icon group-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><circle cx="8" cy="8" r="3"/><circle cx="17" cy="9" r="2"/><path d="M2.5 19c.5-4 3-6 5.5-6s5 2 5.5 6M14 15c3.5-.8 6.5.8 7.5 4"/></svg>
                        </span>
                        <span class="directory-card-copy">
                            <strong>{{ $group->name }}</strong>
                            <small>Item group</small>
                        </span>
                        <svg class="directory-card-arrow" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
                    </a>
                    <p class="directory-card-description">{{ $group->description ?: 'No description provided.' }}</p>
                    <div class="directory-card-actions">
                        @can('groups.delete')
                            <x-bulk-delete-checkbox form="bulk-delete-groups" :value="$group->id" :label="$group->name" />
                        @endcan
                        @can('groups.edit')
                            <a class="warningbtn" href="{{ route('group.edit', $group) }}">Edit</a>
                        @endcan
                        @can('groups.delete')
                            <form action="{{ route('group.destroy', $group) }}" method="POST">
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
