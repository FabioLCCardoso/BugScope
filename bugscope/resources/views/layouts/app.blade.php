@extends('layouts.base')
@section('body')
<a href="#conteudo" class="visually-hidden-focusable">Pular para o conteúdo</a>
<aside class="offcanvas-lg offcanvas-start sidebar" id="menu" tabindex="-1" aria-label="Menu principal">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <a href="{{ route('dashboard') }}"><x-brand /></a>
        <button class="btn-close btn-close-white d-lg-none" data-bs-dismiss="offcanvas" data-bs-target="#menu" aria-label="Fechar menu"></button>
    </div>
    <nav aria-label="Navegação">
        <div class="eyebrow">Workspace</div>
        @foreach([['dashboard','grid-1x2','Visão geral'],['projects.index','folder2','Projetos'],['bugs.index','bug','Bugs']] as [$to,$icon,$text])
            <a href="{{ route($to) }}" @class(['navitem','selected'=>request()->routeIs(explode('.',$to)[0].'*') || request()->routeIs($to)])>
                <i class="bi bi-{{ $icon }}"></i>{{ $text }}
            </a>
        @endforeach
        <div class="rail-break"></div>
        <div class="d-flex justify-content-between align-items-center">
            <div class="eyebrow">Meus projetos</div>
            <a class="mini-action" aria-label="Novo projeto" title="Novo projeto" href="{{ route('projects.create') }}"><i class="bi bi-plus-lg"></i></a>
        </div>
        @forelse($railProjects as $item)
            <a class="navitem compact" href="{{ route('projects.show',$item) }}"><x-project-icon :project="$item"/><span class="text-truncate">{{ $item->name }}</span></a>
        @empty
            <a class="navitem compact" href="{{ route('projects.create') }}">Criar primeiro projeto</a>
        @endforelse
    </nav>
    <div class="profile">
        <span class="avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name,0,1)) }}</span>
        <div class="flex-grow-1 overflow-hidden"><strong class="d-block text-truncate">{{ auth()->user()->name }}</strong><small class="d-block text-truncate">{{ auth()->user()->email }}</small></div>
        <form action="{{ route('logout') }}" method="post">@csrf<button class="mini-action" title="Sair" aria-label="Sair"><i class="bi bi-box-arrow-right"></i></button></form>
    </div>
</aside>
<div class="workspace">
    <header class="topbar">
        <button class="btn btn-light d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#menu" aria-label="Abrir menu"><i class="bi bi-list"></i></button>
        <div class="crumb d-none d-sm-flex align-items-center gap-2">
            <i class="bi bi-layers"></i> Workspace <i class="bi bi-chevron-right small"></i> <strong>@yield('section','Visão geral')</strong>
        </div>
        <form class="quick-search ms-auto" method="get" action="{{ route('bugs.index') }}">
            <i class="bi bi-search"></i><input name="q" type="search" id="quick-search" maxlength="100" placeholder="Buscar bugs..." aria-label="Buscar bugs"><kbd>/</kbd>
        </form>
        <a class="btn btn-primary" href="{{ $railProjects->isEmpty() ? route('projects.create') : route('bugs.create',isset($project) && $project->exists ? ['project'=>$project->id] : []) }}">
            <i class="bi bi-plus-lg"></i> {{ $railProjects->isEmpty() ? 'Novo projeto' : 'Novo bug' }}
        </a>
    </header>
    <main id="conteudo" class="page">
        <x-alerts />
        @yield('content')
    </main>
</div>
@endsection
