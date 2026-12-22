<x-Layout title="Projects">
    <div class="page-header">
        <div><h1>Projects</h1><p>Manage project orders and organize them into groups.</p></div>
        <a class="btn" href="{{ route('project.create') }}">Add Project</a>
    </div>

    <div class="table-toolbar">
        <h2>Project Groups</h2>
        <a class="text-link" href="{{ route('projectGroup.create') }}">Add Project Group</a>
    </div>
    @if ($projectGroups->isEmpty())
        <section class="content-card empty-state">
            <strong>No project groups found</strong>
            <p>Create a project group to organize projects.</p>
        </section>
    @else
        <section class="project-group-list" aria-label="Project groups">
            @foreach ($projectGroups as $projectGroup)
                <article class="project-group-card">
                    <a class="project-group-main" href="{{ route('projectGroup.show', $projectGroup) }}">
                        <span class="project-group-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><path d="M4 5h16v14H4zM8 9h8M8 13h5M8 17h3"/></svg>
                        </span>
                        <span class="project-group-copy">
                            <strong>{{ $projectGroup->name }}</strong>
                            <small>{{ $projectGroup->projects_count }} {{ \Illuminate\Support\Str::plural('project', $projectGroup->projects_count) }}</small>
                        </span>
                        <svg class="project-group-arrow" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
                    </a>
                    <div class="project-group-actions">
                        <a class="warningbtn" href="{{ route('projectGroup.edit', $projectGroup) }}">Edit</a>
                        <form action="{{ route('projectGroup.destroy', $projectGroup) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="dangerbtn" type="submit">Delete</button>
                        </form>
                    </div>
                </article>
            @endforeach
        </section>
    @endif

    <div class="table-toolbar">
        <h2>Recorded Projects</h2>
        <span>{{ $projects->count() }} {{ \Illuminate\Support\Str::plural('project', $projects->count()) }}</span>
    </div>
    <section class="content-card table-wrap" aria-label="Recorded projects">
        <table>
            <thead>
                <tr>
                    <th>Project Number</th>
                    <th>Customer</th>
                    <th>Project Group</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($projects as $project)
                    <tr onclick="window.location='{{ route('project.show', $project) }}'" style="cursor: pointer;">
                        <td><strong>{{ $project->project_number }}</strong></td>
                        <td>{{ $project->customer->name ?? '—' }}</td>
                        <td>{{ $project->projectGroup->name ?? '—' }}</td>
                        <td>{{ $project->status }}</td>
                        <td class="table-actions">
                            <a class="warningbtn" href="{{ route('project.edit', $project) }}">Edit</a>
                            <form action="{{ route('project.destroy', $project) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="dangerbtn" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5">No projects have been created yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
</x-Layout>
