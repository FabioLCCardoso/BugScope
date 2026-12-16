@extends('layouts.base')
@section('body')
    <main class="page"><div class="panel">
        <h1>Bem-vindo, {{ auth()->user()->name }}</h1>
        <form action="{{ route('logout') }}" method="post">
            @csrf
            <button class="btn btn-primary">Sair</button>
        </form>
    </div></main>
@endsection
