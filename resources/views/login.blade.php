
@extends('layouts.app')

@section('title', 'Loja de Pelúcias - Login')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/loginstyle.css') }}">
@endsection

@section('content')
    <header>
        <h1>Loja de Pelucias ♡ Login</h1>
    </header>
    <main>
        <form method= "POST" action="/">
            @csrf

            <label>Email</label>
            <input type="email" name="email" required>

            <label>Senha</label>
            <input type="password" name="password" required>

            <button type="submit">Entrar</button>

            @error('email')
                <p>{{ $message }}</p>
            @enderror
        </form>
    </main>
     <footer>
        <p>Loja de Pelucias. Todos os direitos reservados.&copy;</p>
    </footer>
@endsection
