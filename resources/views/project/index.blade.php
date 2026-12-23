<x-Layout title="Projects">
    <div class="page-header">
        <div><h1>Projects</h1><p>Manage project orders and organize them into groups.</p></div>
        @can('projects.create')
            <a class="btn" href="{{ route('project.create') }}">Add Project</a>
        @endcan
    </div>

    @can('project_groups.view')
        <div class="table-toolbar">
            <h2>Project Groups</h2>
            @can('project_groups.create')
                <a class="btn btn-primary" href="{{ route('projectGroup.create') }}">Add Project Group</a>
            @endcan
        </div>
        @if ($projectGroups->isEmpty())
            <section class="content-card empty-state">
                <strong>No project groups found</strong>
                <p>Create a project group to organize projects.</p>
            </section>
        @else
            @can('project_groups.delete')
                <x-bulk-delete-form id="bulk-delete-project-groups-on-projects" :action="route('bulkDelete', ['entity' => 'projectGroup'])" label="project groups" />
            @endcan
            <section class="project-group-list" aria-label="Project groups">
                @foreach ($projectGroups as $projectGroup)
                    <article class="project-group-card">
                        <a class="project-group-main" href="{{ route('projectGroup.show', $projectGroup) }}">
                            <span class="project-group-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24"><path d="M4 5h16v14H4zM8 9h8M8 13h5M8 17h3"/></svg>
                            </span>
                            <span class="project-group-copy">
                                <strong>{{ $projectGroup->name }}</strong>
                                @can('projects.view')
                                    <small>{{ $projectGroup->projects_count }} {{ \Illuminate\Support\Str::plural('project', $projectGroup->projects_count) }}</small>
                                @endcan
                            </span>
                            <svg class="project-group-arrow" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
                        </a>
                        <div class="project-group-actions">
                            @can('project_groups.delete')
                                <x-bulk-delete-checkbox form="bulk-delete-project-groups-on-projects" :value="$projectGroup->id" :label="$projectGroup->name" />
                            @endcan
                            @can('project_groups.edit')
                                <a class="warningbtn" href="{{ route('projectGroup.edit', $projectGroup) }}">Edit</a>
                            @endcan
                            @can('project_groups.delete')
                                <form action="{{ route('projectGroup.destroy', $projectGroup) }}" method="POST">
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
    @endcan

    @can('projects.view')
        <div class="table-toolbar">
            <h2>Recorded Projects</h2>
            <span>{{ $projects->count() }} {{ \Illuminate\Support\Str::plural('project', $projects->count()) }}</span>
        </div>
        <section class="content-card table-wrap" aria-label="Recorded projects">
            @can('projects.delete')
                <x-bulk-delete-form id="bulk-delete-projects" :action="route('bulkDelete', ['entity' => 'project'])" label="projects" />
            @endcan
            <table>
                <thead>
                    <tr>
                        @can('projects.delete')<th>Select</th>@endcan
                        <th>Project Number</th>
                        <th>Customer</th>
                        @can('boms.view')<th>BOM</th>@endcan
                        <th>Project Group</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($projects as $project)
                        <tr onclick="window.location='{{ route('project.show', $project) }}'" style="cursor: pointer;">
                            @can('projects.delete')
                                <td><x-bulk-delete-checkbox form="bulk-delete-projects" :value="$project->id" :label="$project->project_number" /></td>
                            @endcan
                            <td><strong>{{ $project->project_number }}</strong></td>
                            <td>
                                @if (Auth::user()->canAccess('parties.view') && $project->customer)
                                    <a href="{{ route('party.show', $project->customer) }}">{{ $project->customer->name }}</a>
                                @else
                                    —
                                @endif
                            </td>
                            @can('boms.view')
                                <td>
                                    @if ($project->bom)
                                        <a href="{{ route('bom.show', $project->bom) }}">{{ $project->bom->bom_number }}</a>
                                    @else
                                        —
                                    @endif
                                </td>
                            @endcan
                            <td>
                                @if (Auth::user()->canAccess('project_groups.view') && $project->projectGroup)
                                    <a href="{{ route('projectGroup.show', $project->projectGroup) }}">{{ $project->projectGroup->name }}</a>
                                @else
                                    —
                                @endif
                            </td>
                            <td>{{ $project->status }}</td>
                            <td class="table-actions">
                                @can('projects.edit')
                                    <a class="warningbtn" href="{{ route('project.edit', $project) }}">Edit</a>
                                @endcan
                                @can('projects.delete')
                                    <form action="{{ route('project.destroy', $project) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button class="dangerbtn" type="submit">Delete</button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="{{ (Auth::user()->canAccess('boms.view') ? 6 : 5) + (Auth::user()->canAccess('projects.delete') ? 1 : 0) }}">No projects have been created yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    @endcan
</x-Layout>
