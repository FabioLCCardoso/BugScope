@extends('layouts.app')
@section('title','Projetos')
@section('section','Projetos')
@section('content')
<div class="heading"><div><h1>Projetos</h1><p class="sub">Espaços de trabalho que você criou ou dos quais participa.</p></div>
<a href="{{ route('projects.create') }}" class="btn btn-primary"><i class="bi bi-folder-plus"></i> Novo projeto</a></div>
<div class="row g-3 mb-4">
@forelse($projects as $project)
<div class="col-md-6 col-xl-4"><article class="panel h-100 d-flex flex-column">
    <div class="panel-head"><x-project-icon :project="$project"/><small class="muted">{{ $project->owner_id===auth()->id() ? 'Proprietário' : 'Participante' }}</small></div>
    <h2 class="text-break mb-2"><a href="{{ route('projects.show',$project) }}">{{ $project->name }} <i class="bi bi-arrow-up-right small"></i></a></h2>
    <p class="muted text-break">{{ Str::limit($project->description ?: 'Sem descrição',100) }}</p>
    <div class="mt-auto pt-3 border-top d-flex align-items-center gap-3 small"><span><i class="bi bi-bug"></i> {{ $project->bugs_count }} bugs</span><span>{{ $project->active_count }} ativos</span><span class="ms-auto"><i class="bi bi-people"></i> {{ $project->members_count+1 }}</span></div>
</article></div>
@empty
<div class="col-12"><div class="panel empty"><i class="bi bi-folder-plus"></i><h2>Nenhum projeto cadastrado.</h2>Crie um projeto para organizar os primeiros bugs.</div></div>
@endforelse
</div>
{{ $projects->links() }}
@endsection
