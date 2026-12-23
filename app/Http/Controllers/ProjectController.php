<?php

namespace App\Http\Controllers;

use App\Models\Bom;
use App\Models\Party;
use App\Models\PartyGroup;
use App\Models\Project;
use App\Models\ProjectGroup;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Manages projects and translates selected BOM numbers to stable BOM IDs. */
class ProjectController extends Controller
{
    private const STATUSES = ['Not Started', 'Running', 'Closed', 'Hold', 'Cancelled'];

    public function index()
    {
        $user = request()->user();
        $projectQuery = Project::query()->orderBy('project_number');

        foreach ([
            'parties.view' => 'customer',
            'boms.view' => 'bom',
            'project_groups.view' => 'projectGroup',
        ] as $permission => $relation) {
            if ($user->canAccess($permission)) {
                $projectQuery->with($relation);
            }
        }

        $projects = $user->canAccess('projects.view') ? $projectQuery->get() : collect();
        $projectGroups = $user->canAccess('project_groups.view')
            ? ProjectGroup::withCount('projects')->orderBy('name')->get()
            : collect();

        return view('project.index', compact('projects', 'projectGroups'));
    }

    public function create()
    {
        return view('project.create', $this->formOptions());
    }

    public function store(Request $request)
    {
        $fields = $request->validate($this->rules());
        $project = Project::create($this->resolveBomId($fields));

        if ($request->expectsJson()) {
            return response()->json([
                'value' => $project->id,
                'label' => $project->project_number,
            ], 201);
        }

        return redirect()->route('project.index')->with('success', 'Project created successfully.');
    }

    public function show(Project $project)
    {
        $relations = [];

        if (request()->user()->canAccess('parties.view')) {
            $relations[] = 'customer';
        }

        if (request()->user()->canAccess('boms.view')) {
            $relations[] = request()->user()->canAccess('bom_items.view') ? 'bom.bomItems.item' : 'bom';
        }

        if (request()->user()->canAccess('project_groups.view')) {
            $relations[] = 'projectGroup';
        }

        if (request()->user()->canAccess('voucher_entries.view')) {
            $relations[] = 'voucherEntry.voucher';
            if (request()->user()->canAccess('parties.view')) {
                $relations[] = 'voucherEntry.party';
            }
        }

        $project->load($relations);

        return view('project.show', compact('project'));
    }

    public function edit(Project $project)
    {
        return view('project.edit', $this->formOptions() + compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $fields = $request->validate($this->rules($project));
        $project->update($this->resolveBomId($fields));

        return redirect()->route('project.show', $project)->with('success', 'Project updated successfully.');
    }

    public function destroy(Project $project)
    {
        if (! $this->deleteUnlessReferenced($project)) {
            return back()->with('error', 'This project is in use and cannot be deleted.');
        }

        return redirect()->route('project.index')->with('success', 'Project deleted successfully.');
    }

    private function formOptions(): array
    {
        return [
            'customers' => Party::with('partyGroup')
                ->whereHas('partyGroup', fn ($query) => $query->where('type', 'Customer'))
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
                Rule::unique('projects', 'project_number')->ignore($project?->id),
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

    private function resolveBomId(array $fields): array
    {
        $bom = Bom::where('bom_number', $fields['bom_number'])->firstOrFail();
        unset($fields['bom_number']);
        $fields['bom_id'] = $bom->id;

        return $fields;
    }
}
