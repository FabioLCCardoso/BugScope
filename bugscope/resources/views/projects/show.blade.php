@extends('layouts.app')
@section('title',$project->name)
@section('section','Projetos')
@section('content')
<a href="{{ route('projects.index') }}" class="muted-link">← Projetos</a>
<div class="heading">
    <div><h1>{{ $project->name }}</h1><p class="sub prose">{{ $project->description }}</p></div>
    @can('update',$project)<a class="btn btn-light" href="{{ route('projects.edit',$project) }}"><i class="bi bi-pencil"></i> Editar projeto</a>@endcan
</div>
<div class="panel mb-4">
    <div class="panel-head"><h2>Bugs do projeto ({{ $bugs->total() }})</h2><a href="{{ route('bugs.index',['project'=>$project->id]) }}" class="text-link">Filtrar bugs <i class="bi bi-arrow-right"></i></a></div>
    @include('bugs.table',['hideProject'=>true])
    {{ $bugs->links() }}
</div>
<section class="panel"><div class="panel-head"><h2>Participantes</h2></div>
    @foreach($project->members->prepend($project->owner) as $user)
        <div class="person"><span class="avatar">{{ mb_strtoupper(mb_substr($user->name,0,1)) }}</span><div>{{ $user->name }}<br><small>{{ $user->id===$project->owner_id?'Proprietário':'Participante' }}</small></div>
        @can('update',$project)
        @if($user->id!==$project->owner_id)
            <form class="ms-auto" method="post" action="{{ route('members.destroy',[$project,$user]) }}" data-confirm="Remover o acesso desta pessoa e liberar os bugs atribuídos a ela?">@csrf @method('delete')<button class="btn btn-light btn-sm">Remover</button></form>
        @endif
        @endcan</div>
    @endforeach
    @can('update',$project)
    <form method="post" action="{{ route('members.store',$project) }}" class="border-top pt-3 mt-4">
        @csrf
        <label class="form-label" for="email">Adicionar uma conta já cadastrada</label>
        <div class="actions"><input id="email" type="email" required name="email" placeholder="E-mail do participante" class="form-control" style="max-width:350px" maxlength="190">
        <button class="btn btn-light"><i class="bi bi-person-plus"></i> Adicionar</button></div>
    </form>
    @endcan
</section>
@endsection
