<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class MemberController extends Controller
{
    public function store(Request $request, Project $project): RedirectResponse
    {
        Gate::authorize('update', $project);
        $email = $request->validate(['email' => ['required', 'email', 'max:190']])['email'];
        $person = User::where('email', mb_strtolower($email))->first();
        DB::transaction(function () use ($person, $project): void {
            $locked = Project::lockForUpdate()->findOrFail($project->id);
            if (! $person || $locked->includes($person->id)) {
                throw ValidationException::withMessages(['email' => 'Informe o e-mail de uma conta cadastrada que ainda não participa deste projeto.']);
            }
            $locked->members()->attach($person->id);
        });

        return to_route('projects.show', $project)->with('success', 'Participante adicionado.');
    }

    public function destroy(Project $project, User $user): RedirectResponse
    {
        Gate::authorize('update', $project);
        DB::transaction(function () use ($project, $user): void {
            $locked = Project::lockForUpdate()->findOrFail($project->id);
            abort_unless($locked->members()->detach($user->id), 404);
            $locked->bugs()->where('assignee_id', $user->id)->update(['assignee_id' => null]);
        });

        return to_route('projects.show', $project)->with('success','Participante removido. Os bugs dele ficaram sem responsável.');
    }
}
