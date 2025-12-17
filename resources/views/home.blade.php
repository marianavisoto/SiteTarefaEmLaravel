
@extends('layouts.app')

@section('title', 'Loja de Pelúcias - Home')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/homestyle.css') }}">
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
        <section>
            <h2 class="Quem">Quem somos nós?</h2>
            <p>Nossa loja nasceu do desejo de espalhar carinho através de algo simples e mágico: bichinhos de pelúcia!</p>
            <p>Cada pelúcia que escolhemos é pensada com carinho para ser mais do que um brinquedo — ela pode ser um amigo, um presente especial ou um companheiro de momentos felizes (e até dos dias difíceis).</p>
            <p>Acreditamos que todo mundo merece um amiguinho macio para abraçar, seja criança, adulto ou alguém com alma sonhadora. Nosso compromisso é trazer ternura, qualidade e encanto em cada detalhe.</p>
            <p>Aqui, cada pelúcia tem uma história esperando por você.</p>
            <p>E quem sabe… o seu novo melhor amigo está só a um clique de distância!</p>
        </section>
        <section>
            <h2 class="Feedback">Dê-nos seu feedback!</h2>
            <form >
                <fieldset>
                    <legend>Faça seu comentário</legend>
                    <textarea name="comments" id="comments" rows="4" cols="50" placeholder="Digite seus comentários aqui..."></textarea><br>
                    <button onclick="alert('FEEDBACK ENVIADO')">Envie o feedback</button>
                </fieldset>    
            </form>
        </section>
    </main>
    <footer>
        <p>Loja de Pelucias. Todos os direitos reservados.&copy;</p>
    </footer>
@endsection
