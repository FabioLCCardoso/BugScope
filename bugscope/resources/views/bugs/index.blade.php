@extends('layouts.app')
@section('title','Bugs')
@section('section','Bugs')
@section('content')
<div class="heading"><div><h1>Bugs</h1><p class="sub">Consulte os registros dos seus projetos.</p></div></div>
<div class="panel">
    <form id="filters" method="get" action="{{ route('bugs.index') }}" class="row g-2 mb-4">
        <div class="col-md-6 col-xl-4"><label class="form-label" for="q">Buscar</label><input class="form-control" type="search" id="q" name="q" value="{{ $filters['q']??'' }}" maxlength="100" placeholder="Título, descrição ou #ID"></div>
        <div class="col-md-6 col-xl-4"><label class="form-label" for="project">Projeto</label>
            <select id="project" class="form-select" name="project"><option value="">Todos os projetos</option>
            @foreach($projects as $option)<option value="{{ $option->id }}" @selected(($filters['project']??'')==$option->id)>{{ $option->name }}</option>@endforeach
            </select>
        </div>
        <div class="col-md-6 col-xl-4"><label class="form-label" for="assigned">Responsável</label>
            <select id="assigned" name="assigned" class="form-select">
                <option value="">Todos</option><option value="me" @selected(($filters['assigned']??'')==='me')>Atribuídos a mim</option><option value="unassigned" @selected(($filters['assigned']??'')==='unassigned')>Sem responsável</option>
            </select>
        </div>
        @foreach(['status'=>['Status',\App\Enums\Status::cases()],'priority'=>['Prioridade',\App\Enums\Priority::cases()],'severity'=>['Severidade',\App\Enums\Severity::cases()]] as $field=>[$label,$options])
            <div class="col-6 col-md-3"><label class="form-label" for="{{ $field }}">{{ $label }}</label>
            <select class="form-select" id="{{ $field }}" name="{{ $field }}"><option value="">Qualquer</option>
                @foreach($options as $option)<option value="{{ $option->value }}" @selected(($filters[$field]??'')===$option->value)>{{ $option->label() }}</option>@endforeach
            </select></div>
        @endforeach
        <div class="col-6 col-md-12 col-xl-3 actions align-items-end"><button class="btn btn-primary" type="submit">Filtrar</button><a class="btn btn-light" href="{{ route('bugs.index') }}">Limpar</a></div>
    </form>
    <section id="results" aria-live="polite">
        <h2 class="mb-3">Resultados ({{ $bugs->total() }})</h2>
        @include('bugs.table')
        {{ $bugs->onEachSide(1)->links() }}
    </section>
</div>
@endsection
