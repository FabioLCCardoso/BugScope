@extends('layouts.app')
@section('title',$project->exists?'Editar projeto':'Novo projeto')
@section('section','Projetos')
@section('content')
<div class="narrow">
    <a href="{{ route('projects.index') }}" class="muted-link">← Projetos</a>
    <h1 class="mb-4">@yield('title')</h1>
    <form class="panel stack" method="post" action="{{ $project->exists?route('projects.update',$project):route('projects.store') }}">
        @csrf
        @if($project->exists) @method('put') @endif
        <div><label class="form-label" for="name">Nome do projeto</label>
        <input name="name" id="name" class="form-control" placeholder="Ex. Loja Online" required minlength="2" maxlength="80" value="{{ old('name',$project->name) }}"></div>
        <div><label class="form-label" for="description">Descrição (opcional)</label>
        <textarea name="description" id="description" class="form-control" rows="5" maxlength="2000">{{ old('description',$project->description) }}</textarea></div>
        <div class="actions justify-content-end"><a class="btn btn-light" href="{{ $project->exists?route('projects.show',$project):route('projects.index') }}">Cancelar</a>
        <button class="btn btn-primary">{{ $project->exists?'Salvar alterações':'Criar projeto' }}</button></div>
    </form>
    @if($project->exists)
    <form method="post" class="mt-4 panel" action="{{ route('projects.destroy',$project) }}" data-confirm="Excluir definitivamente este projeto, seus bugs e comentários?">
        @csrf @method('delete')
        <p>Excluir o projeto apaga todos os seus bugs, comentários e históricos.</p>
        <button class="btn btn-outline-danger">Excluir projeto</button>
    </form>
    @endif
</div>
@endsection
