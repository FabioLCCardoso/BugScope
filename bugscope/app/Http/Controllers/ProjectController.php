<?php

namespace App\Http\Controllers;

use App\Enums\Status;
use App\Http\Requests\ProjectRequest;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        $projects = Project::accessibleTo($request->user())->withCount(['members', 'bugs',
            'bugs as active_count' => fn ($q) => $q->where('status', '!=', Status::Resolved->value)])
            ->orderBy('name')->orderBy('id')->paginate(12);

        return view('projects.index', compact('projects'));
    }

    public function create(): View
    {
        return view('projects.form', ['project' => new Project]);
    }

    public function store(ProjectRequest $request): RedirectResponse
    {
        $project = $request->user()->projects()->create($request->validated());

        return to_route('projects.show', $project)->with('success', 'Projeto criado.');
    }

    public function show(Project $project): View
    {
        Gate::authorize('view', $project);
        $project->load(['owner', 'members']);
        $bugs = $project->bugs()->with(['assignee', 'project'])->latest('updated_at')->orderByDesc('id')->paginate(8);

        return view('projects.show', compact('project', 'bugs'));
    }

    public function edit(Project $project): View
    {
        Gate::authorize('update', $project);

        return view('projects.form', compact('project'));
    }

    public function update(ProjectRequest $request, Project $project): RedirectResponse
    {
        $project->update($request->validated());

        return to_route('projects.show', $project)->with('success', 'Projeto atualizado.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        Gate::authorize('delete', $project);
        $project->delete();

        return to_route('projects.index')->with('success','Projeto e bugs relacionados excluídos.');
    }
}
