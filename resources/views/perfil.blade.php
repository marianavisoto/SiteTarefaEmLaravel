
@extends('layouts.app')

@section('title', 'Loja de Pelúcias - Perfil')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/perfilstyle.css') }}">
@endsection

@section('content')
    <header>
        <h1>Loja de Pelucias ♡</h1>
        <h2>Encontre o amiguinho perfeito para você!</h2>
        <nav>
            <ul class="menu">
                <li><a href="/home">Home</a></li>
                <li><a href="/perfil">Perfil</a></li>
                <li><a href="/list">Lista</a></li>
                <li>
                    <form method="POST" action="/logout">
                        @csrf
                        <button class="button-sair">Sair</button>
                    </form>
                </li>
            </ul>
        </nav>
    </header>
    <main>
        <fieldset>
            <p><strong>Nome:</strong> {{auth()->user()->name }}</p>
            <p><strong>Email:</strong> {{ auth()->user()->email }}</p>
        </fieldset>
    </main>
    <footer>
        <p>Loja de Pelucias. Todos os direitos reservados.&copy;</p>
    </footer>
@endsection

