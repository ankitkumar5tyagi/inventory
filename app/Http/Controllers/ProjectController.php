<?php

namespace App\Http\Controllers;

use App\Models\Bom;
use App\Models\Party;
use App\Models\PartyGroup;
use App\Models\Project;
use App\Models\ProjectGroup;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProjectController extends Controller
{
    private const STATUSES = ['Not Started', 'Running', 'Closed', 'Hold', 'Cancelled'];

    public function index()
    {
        $projects = Project::with(['customer', 'bom', 'projectGroup'])->orderBy('project_number')->get();
        $projectGroups = ProjectGroup::withCount('projects')
            ->with(['projects' => fn ($query) => $query
                ->with(['customer', 'bom'])
                ->orderBy('project_number')])
            ->orderBy('name')
            ->get();

        return view('project.index', compact('projects', 'projectGroups'));
    }

    public function create()
    {
        return view('project.create', $this->formOptions());
    }

    public function store(Request $request)
    {
        $fields = $request->validate($this->rules());
        Project::create($fields);

        return redirect()->route('project.index')->with('success', 'Project created successfully.');
    }

    public function show(Project $project)
    {
        $project->load(['customer', 'bom.bomItems.item', 'projectGroup']);

        return view('project.show', compact('project'));
    }

    public function edit(Project $project)
    {
        return view('project.edit', $this->formOptions() + compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $fields = $request->validate($this->rules($project));
        $project->update($fields);

        return redirect()->route('project.show', $project)->with('success', 'Project updated successfully.');
    }

    public function destroy(Project $project)
    {
        $project->delete();

        return redirect()->route('project.index')->with('success', 'Project deleted successfully.');
    }

    private function formOptions(): array
    {
        return [
            'customers' => Party::whereHas('partyGroup', fn ($query) => $query->where('type', 'Customer'))
                ->orderBy('name')
                ->get(),
            'boms' => Bom::orderBy('bom_number')->get(),
            'projectGroups' => ProjectGroup::orderBy('name')->get(),
            'statuses' => self::STATUSES,
        ];
    }

    private function rules(?Project $project = null): array
    {
        return [
            'project_number' => [
                'required',
                'string',
                'max:64',
                Rule::unique('projects', 'project_number')->ignore($project?->project_number, 'project_number'),
            ],
            'customer_id' => [
                'required',
                'integer',
                Rule::exists('parties', 'id')->where(fn ($query) => $query->whereIn(
                    'party_group_id',
                    PartyGroup::where('type', 'Customer')->select('id')
                )),
            ],
            'bom_number' => ['required', 'string', 'exists:boms,bom_number'],
            'project_group_id' => ['required', 'integer', 'exists:project_groups,id'],
            'order_qty' => ['required', 'numeric', 'gt:0'],
            'start_date' => ['nullable', 'date'],
            'closed_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'status' => ['required', Rule::in(self::STATUSES)],
        ];
    }
}
