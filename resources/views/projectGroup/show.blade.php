<x-Layout title="Project Group {{ $projectGroup->name }}">
    <div class="page-header">
        <div><h1>{{ $projectGroup->name }}</h1><p>{{ $projectGroup->description }}</p></div>
        <div class="page-header-actions">
            <a class="btn btn-secondary" href="{{ Auth::user()->canAccess('projects.view') ? route('project.index') : route('projectGroup.index') }}">Back</a>
            @can('project_groups.edit')
                <a class="btn" href="{{ route('projectGroup.edit', $projectGroup) }}">Edit Project Group</a>
            @endcan
        </div>
    </div>
    @if (Auth::user()->canAccess('projects.view') && $statusCounts->isNotEmpty())
        <nav class="project-group-filters" aria-label="Filter projects by status">
            <a class="{{ $selectedStatus === 'all' ? 'active' : '' }}" href="{{ route('projectGroup.show', $projectGroup) }}">
                All Statuses <span>{{ $statusCounts->sum('projects_count') }}</span>
            </a>
            @foreach ($statusCounts as $statusCount)
                <a class="{{ $selectedStatus === $statusCount->status ? 'active' : '' }}" href="{{ route('projectGroup.show', ['projectGroup' => $projectGroup, 'status' => $statusCount->status]) }}">
                    {{ $statusCount->status }} <span>{{ $statusCount->projects_count }}</span>
                </a>
            @endforeach
        </nav>
    @endif
    @can('projects.view')
    <section class="content-card table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Project Number</th>
                    <th>Customer</th>
                    <th>BOM</th>
                    <th>Order Qty</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($projectGroup->projects as $project)
                    <tr onclick="window.location='{{ route('project.show', $project) }}'" style="cursor: pointer;">
                        <td><strong>{{ $project->project_number }}</strong></td>
                        <td>
                            @if ($project->customer && Auth::user()->canAccess('parties.view'))
                                <a href="{{ route('party.show', $project->customer) }}">{{ $project->customer->name }}</a>
                            @else
                                —
                            @endif
                        </td>
                        <td>
                            @if ($project->bom && Auth::user()->canAccess('boms.view'))
                                <a href="{{ route('bom.show', $project->bom) }}">{{ $project->bom->bom_number }}</a>
                            @else
                                —
                            @endif
                        </td>
                        <td>{{ $project->order_qty }}</td>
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
                    <tr><td colspan="6">No projects are assigned to this group with this status.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
    @endcan
</x-Layout>
