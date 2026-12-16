@extends('layouts.base')
@section('title', $register ? 'Criar conta' : 'Entrar')
@section('body')
<main class="auth-page">
    <div class="auth-visual">
        <x-brand/>
        <div class="scope-art" aria-hidden="true"><i class="bi bi-bug-fill"></i></div>
        <div class="auth-copy"><h2>Todo bug tem uma história.</h2><p>Do primeiro relato até a resolução, acompanhe cada mudança com sua equipe.</p></div>
    </div>
    <section class="auth-panel">
        <div>
            <h1>{{ $register ? 'Crie sua conta' : 'Entre no BugScope' }}</h1>
            <p class="sub mb-4">{{ $register ? 'Use seu e-mail para participar de projetos.' : 'Acesse seus projetos e acompanhe os bugs da equipe.' }}</p>
            <x-alerts/>
            <form method="post" action="{{ route($register ? 'register' : 'login') }}" class="stack">
                @csrf
                @if($register)
                <div><label class="form-label" for="name">Nome</label><input class="form-control" id="name" name="name" autocomplete="name" value="{{ old('name') }}" required minlength="2" maxlength="80"></div>
                @endif
                <div><label class="form-label" for="email">E-mail</label><input class="form-control" id="email" type="email" name="email" value="{{ old('email') }}" placeholder="voce@exemplo.com" autocomplete="email" maxlength="190" required></div>
                <div>
                    <label class="form-label" for="password">Senha</label>
                    <input class="form-control" id="password" type="password" name="password" required autocomplete="{{ $register ? 'new-password' : 'current-password' }}" @if($register) minlength="8" maxlength="72" @endif>
                    @if($register)<div class="form-text">Use de 8 a 72 caracteres.</div>@endif
                </div>
                @if($register)
                <div><label class="form-label" for="password_confirmation">Confirme a senha</label><input class="form-control" id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" required></div>
                @endif
                <button class="btn btn-primary mt-1 py-3">{{ $register ? 'Criar conta' : 'Entrar' }} <i class="bi bi-arrow-right"></i></button>
            </form>
            <p class="text-center mt-4">{{ $register ? 'Já tem uma conta?' : 'Primeiro acesso?' }} <a class="text-link" href="{{ route($register ? 'login' : 'register') }}">{{ $register ? 'Entrar' : 'Criar conta' }}</a></p>
        </div>
    </section>
</main>
@endsection
