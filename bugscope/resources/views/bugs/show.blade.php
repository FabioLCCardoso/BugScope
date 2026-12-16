@extends('layouts.app')
@section('title','Bug #'.$bug->id)
@section('section','Bugs')
@section('content')
<a href="{{ route('projects.show',$bug->project) }}" class="muted-link text-break">← {{ $bug->project->name }}</a>
<div class="heading">
    <div><div class="eyebrow muted mb-2">Bug #{{ $bug->id }}</div><h1>{{ $bug->title }}</h1></div>
    <div class="actions"><a class="btn btn-primary" href="{{ route('bugs.edit',$bug) }}"><i class="bi bi-pencil"></i> Editar bug</a>
        @can('delete',$bug)
        <form action="{{ route('bugs.destroy',$bug) }}" method="post" data-confirm="Excluir este bug, seu histórico e seus comentários?">@csrf @method('delete')<button class="btn btn-outline-danger">Excluir</button></form>
        @endcan
    </div>
</div>
<div class="split">
    <div class="stack">
        <article class="panel"><h2 class="mb-3">Descrição</h2><div class="prose">{{ $bug->description }}</div></article>
        <section class="panel">
            <h2 class="mb-3">Comentários ({{ $bug->comments->count() }})</h2>
            <form method="post" action="{{ route('comments.store',$bug) }}">
                @csrf
                <textarea name="content" rows="3" aria-label="Comentário" class="form-control mb-2" placeholder="Compartilhe uma atualização..." required maxlength="2000">{{ old('content') }}</textarea>
                <button class="btn btn-light">Comentar</button>
            </form>
            @foreach($bug->comments as $comment)
            <article class="border-top mt-3 pt-3">
                <strong class="text-break">{{ $comment->user->name }}</strong> <small class="muted">{{ $comment->created_at->format('d/m/Y H:i') }}</small>
                <div class="prose mt-2">{{ $comment->content }}</div>
            </article>
            @endforeach
        </section>
    </div>
    <div class="stack">
        <section class="panel stack">
            <h2>Detalhes</h2>
            @foreach(['status'=>'Status','severity'=>'Severidade','priority'=>'Prioridade'] as $field=>$label)
            <div class="d-flex justify-content-between align-items-center">{{ $label }} <x-tag :value="$bug->$field"/></div>
            @endforeach
            <div class="text-break"><small class="muted d-block">Responsável</small>{{ $bug->assignee?->name??'Sem responsável' }}</div>
            <div class="text-break"><small class="muted d-block">Registrado por</small>{{ $bug->reporter->name }} · {{ $bug->created_at->format('d/m/Y H:i') }}</div>
        </section>
        <section class="panel"><h2>Histórico de status</h2>
        @foreach($bug->changes as $change)
            <div class="mt-3 border-top pt-3"><div class="actions mb-2">@if($change->previous)<x-tag :value="$change->previous"/> → @endif<x-tag :value="$change->current"/></div>
            <small class="muted text-break">{{ $change->user->name }} · {{ $change->created_at->format('d/m/Y H:i') }}</small></div>
        @endforeach
        </section>
    </div>
</div>
@endsection
