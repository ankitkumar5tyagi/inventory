<?php

namespace App\Http\Controllers;

use App\Models\ProjectGroup;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Manages project groups and filters their projects by status. */
class ProjectGroupController extends Controller
{
    public function index()
    {
        if (request()->user()->canAccess('projects.view')) {
            return redirect()->route('project.index');
        }

        $query = ProjectGroup::query()->withCount('projects')->orderBy('name');

        if (request()->user()->canAccess('projects.view')) {
            $query->with(['projects' => fn ($query) => $query
                ->with(['customer', 'bom'])
                ->orderBy('project_number')]);
        }

        $projectGroups = $query->get();

        return view('projectGroup.index', compact('projectGroups'));
    }

    public function show(ProjectGroup $projectGroup, Request $request)
    {
        $statusCounts = request()->user()->canAccess('projects.view')
            ? $projectGroup->projects()
                ->select('status')
                ->selectRaw('COUNT(*) as projects_count')
                ->groupBy('status')
                ->orderBy('status')
                ->get()
            : collect();
        $selectedStatus = (string) $request->query('status', 'all');
        $availableStatuses = $statusCounts->pluck('status')->all();

        if ($selectedStatus !== 'all' && ! in_array($selectedStatus, $availableStatuses, true)) {
            $selectedStatus = 'all';
        }

        if (request()->user()->canAccess('projects.view')) {
            $projectGroup->load(['projects' => function ($query) use ($selectedStatus) {
                $query->with(['customer', 'bom'])
                    ->when($selectedStatus !== 'all', fn ($query) => $query->where('status', $selectedStatus))
                    ->orderBy('project_number');
            }]);
        }

        return view('projectGroup.show', compact('projectGroup', 'statusCounts', 'selectedStatus'));
    }

    public function create()
    {
        return view('projectGroup.create');
    }

    public function store(Request $request)
    {
        $fields = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('project_groups', 'name')],
            'description' => ['nullable', 'string'],
        ]);
        $projectGroup = ProjectGroup::create($fields);

        if ($request->expectsJson()) {
            return response()->json([
                'value' => $projectGroup->id,
                'label' => $projectGroup->name,
            ], 201);
        }

        return redirect()->route('project.index')->with('success', 'Project group created successfully.');
    }

    public function edit(ProjectGroup $projectGroup)
    {
        return view('projectGroup.edit', compact('projectGroup'));
    }

    public function update(Request $request, ProjectGroup $projectGroup)
    {
        $fields = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('project_groups', 'name')->ignore($projectGroup->id),
            ],
            'description' => ['nullable', 'string'],
        ]);
        $projectGroup->update($fields);

        return redirect()->route('project.index')->with('success', 'Project group updated successfully.');
    }

    public function destroy(ProjectGroup $projectGroup)
    {
        if ($projectGroup->projects()->exists()) {
            return back()->with('error', 'This project group is in use and cannot be deleted.');
        }

        if (! $this->deleteUnlessReferenced($projectGroup)) {
            return back()->with('error', 'This project group is in use and cannot be deleted.');
        }

        return redirect()->route('project.index')->with('success', 'Project group deleted successfully.');
    }
}
