<x-Layout title="Project Groups">
    <div class="page-header">
        <div><h1>Project Groups</h1><p>Organize projects into groups.</p></div>
        <a class="btn" href="{{ route('projectGroup.create') }}">Add Project Group</a>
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
                    <details>
                        <summary class="project-group-summary">
                            <span class="project-group-summary-copy">
                                <strong>{{ $projectGroup->name }}</strong>
                                <small>{{ $projectGroup->projects_count }} {{ \Illuminate\Support\Str::plural('project', $projectGroup->projects_count) }}</small>
                            </span>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                        </summary>
                        <div class="project-group-expanded">
                            @if ($projectGroup->description)
                                <p class="project-group-description">{{ $projectGroup->description }}</p>
                            @endif
                            @if ($projectGroup->projects->isEmpty())
                                <p class="project-group-empty">No projects are assigned to this group.</p>
                            @else
                                <div class="project-group-projects">
                                    @foreach ($projectGroup->projects as $project)
                                        <a class="project-group-project" href="{{ route('project.show', $project) }}">
                                            <span>
                                                <strong>{{ $project->project_number }}</strong>
                                                <small>{{ $project->customer->name }} · {{ $project->bom_number }}</small>
                                            </span>
                                            <span class="project-status">{{ $project->status }}</span>
                                        </a>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </details>
                    <div class="project-group-actions">
                        <a class="text-link" href="{{ route('projectGroup.show', $projectGroup) }}">View group details</a>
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
</x-Layout>
