@extends('layouts.app')
@section('title',$bug->exists?'Editar bug #'.$bug->id:'Novo bug')
@section('section','Bugs')
@section('content')
<div class="narrow">
    <a href="{{ route('bugs.index') }}" class="muted-link">← Bugs</a>
    <h1 class="mb-4">@yield('title')</h1>
    <form method="post" class="panel stack" action="{{ $bug->exists?route('bugs.update',$bug):route('bugs.store') }}">
        @csrf
        @if($bug->exists) @method('put') @endif
        <div class="row g-3">
            <div class="col-sm-6">
                <label class="form-label" for="project_id">Projeto</label>
                <select id="project_id" name="project_id" class="form-select" @disabled($bug->exists)>
                    @foreach($projects as $p)<option value="{{ $p->id }}" @selected(old('project_id',$selected->id)==$p->id)>{{ $p->name }}</option>@endforeach
                </select>
            </div>
            <div class="col-sm-6">
                <label class="form-label" for="assignee_id">Responsável</label>
                <select id="assignee_id" name="assignee_id" class="form-select">
                    <option value="">Sem responsável</option>
                    @foreach($projects as $p)
                    <optgroup label="{{ $p->name }}" data-project="{{ $p->id }}">
                        @foreach($p->members->concat([$p->owner]) as $person)
                        <option value="{{ $person->id }}" @selected(old('project_id',$selected->id)==$p->id && old('assignee_id',$bug->assignee_id)==$person->id)>{{ $person->name }}</option>
                        @endforeach
                    </optgroup>
                    @endforeach
                </select>
            </div>
        </div>
        <div><label class="form-label" for="title">Título</label>
            <input name="title" id="title" class="form-control" value="{{ old('title',$bug->title) }}" placeholder="Resuma o problema em uma frase" required minlength="3" maxlength="140">
        </div>
        <div><label class="form-label" for="description">Descrição e passos para reproduzir</label>
            <textarea name="description" id="description" class="form-control" placeholder="O que você fez? O que esperava que acontecesse? O que aconteceu?" rows="7" required maxlength="8000">{{ old('description',$bug->description) }}</textarea>
        </div>
        <div class="row g-3">
        @foreach(['severity'=>['Severidade',\App\Enums\Severity::cases(),'medium'],'priority'=>['Prioridade',\App\Enums\Priority::cases(),'medium'],'status'=>['Status',\App\Enums\Status::cases(),'open']] as $field=>[$label,$options,$default])
            <div class="col-sm-4">
                <label class="form-label" for="{{ $field }}">{{ $label }}</label>
                <select class="form-select" id="{{ $field }}" name="{{ $field }}" required>
                    @foreach($options as $option)<option value="{{ $option->value }}" @selected(old($field,$bug->$field?->value??$default)===$option->value)>{{ $option->label() }}</option>@endforeach
                </select>
            </div>
        @endforeach
        </div>
        <div class="actions justify-content-end mt-2">
            <a class="btn btn-light" href="{{ $bug->exists?route('bugs.show',$bug):route('bugs.index') }}">Cancelar</a>
            <button class="btn btn-primary">{{ $bug->exists?'Salvar alterações':'Registrar bug' }}</button>
        </div>
    </form>
</div>
@endsection
