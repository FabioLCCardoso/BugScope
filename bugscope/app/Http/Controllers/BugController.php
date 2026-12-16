<?php

namespace App\Http\Controllers;

use App\Enums\Priority;
use App\Enums\Severity;
use App\Enums\Status;
use App\Http\Requests\BugRequest;
use App\Models\Bug;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BugController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'severity' => ['nullable', Rule::enum(Severity::class)],
            'priority' => ['nullable', Rule::enum(Priority::class)],
            'status' => ['nullable', Rule::enum(Status::class)],
            'project' => ['nullable', 'integer', 'min:1'],
            'assigned' => ['nullable', Rule::in(['me', 'unassigned'])],
        ]);
        $projects = Project::accessibleTo($request->user())->orderBy('name')->get();
        $query = Bug::accessibleTo($request->user())->with(['project', 'assignee']);
        foreach (['status', 'priority', 'severity'] as $field) {
            if (isset($filters[$field])) {
                $query->where($field, $filters[$field]);
            }
        }
        if (isset($filters['project'])) {
            abort_unless($projects->contains('id', (int) $filters['project']), 403);
            $query->where('project_id', $filters['project']);
        }
        if (isset($filters['assigned'])) {
            $query->where('assignee_id', $filters['assigned'] === 'me' ? $request->user()->id : null);
        }
        if (isset($filters['q'])) {
            $term = $filters['q'];
            $query->where(function ($group) use ($term) {
                $group->whereLike('title', "%{$term}%")->orWhereLike('description', "%{$term}%");
                if (preg_match('/^#?([0-9]{1,15})$/', $term, $matches)) {
                    $group->orWhere('id', (int) $matches[1]);
                }
            });
        }
        $bugs = $query->latest('updated_at')->orderByDesc('id')->paginate(10)->withQueryString();

        return view('bugs.index', compact('bugs', 'projects', 'filters'));
    }

    public function create(Request $request): View|RedirectResponse
    {
        $projectId = $request->validate(['project' => ['nullable', 'integer', 'min:1']])['project'] ?? null;
        $projects = Project::accessibleTo($request->user())->with(['members', 'owner'])->orderBy('name')->get();
        if ($projects->isEmpty()) {
            return to_route('projects.create')->with('success', 'Crie um projeto antes de registrar o primeiro bug.');
        }
        $selected = $projectId ? $projects->firstWhere('id', $projectId) : $projects->first();
        abort_unless($selected, 403);

        return view('bugs.form', ['bug' => new Bug, 'projects' => $projects, 'selected' => $selected]);
    }

    public function store(BugRequest $request): RedirectResponse
    {
        return $this->persist($request, new Bug);
    }

    public function show(Bug $bug): View
    {
        Gate::authorize('view', $bug);
        $bug->load(['reporter', 'assignee', 'comments' => fn ($q) => $q->with('user')->latest('id'),
            'changes' => fn ($q) => $q->with('user')->latest('id')]);

        return view('bugs.show', compact('bug'));
    }

    public function edit(Bug $bug): View
    {
        Gate::authorize('update', $bug);
        $bug->project->load(['members', 'owner']);

        return view('bugs.form', ['bug' => $bug, 'projects' => collect([$bug->project]), 'selected' => $bug->project]);
    }

    public function update(BugRequest $request, Bug $bug): RedirectResponse
    {
        return $this->persist($request, $bug);
    }

    private function persist(BugRequest $request, Bug $bug): RedirectResponse
    {
        $data = $request->safe()->except('project_id');
        $saved = DB::transaction(function () use ($request, $bug, $data): Bug {
            $project = Project::lockForUpdate()->findOrFail($bug->project_id ?? $request->integer('project_id'));
            Gate::authorize('view', $project);
            if (isset($data['assignee_id']) && ! $project->includes((int) $data['assignee_id'])) {
                throw ValidationException::withMessages(['assignee_id' => 'O responsável deve participar do projeto.']);
            }
            if ($bug->exists) {
                $record = $project->bugs()->lockForUpdate()->findOrFail($bug->id);
                $before = $record->status;
            } else {
                $record = $project->bugs()->make();
                $record->reporter()->associate($request->user());
                $before = null;
            }
            $record->fill($data)->save();
            if ($before !== $record->status) {
                $record->recordStatus($request->user(), $before);
            }

            return $record;
        });

        return to_route('bugs.show', $saved)->with('success', $bug->exists ? 'Bug atualizado.' : 'Bug registrado.');
    }

    public function destroy(Bug $bug): RedirectResponse
    {
        Gate::authorize('delete', $bug);
        $bug->delete();

        return to_route('bugs.index')->with('success','Bug excluído.');
    }
}
