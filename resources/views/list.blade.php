
@extends('layouts.app')

@section('title', 'Loja de Pelúcias - List')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/liststyle.css') }}">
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
            <h2 class="stock">Pelúcias em Stock!</h2>
        </section>
        <div class="row">
            <section class="column">
                <figure>
                    <img src="https://cdn.awsli.com.br/564/564164/produto/261936259/s0ba8702be9764323ae46eb9999ce6ddda-ewu12mi5jv.jpg" alt="Capivara Flor"><br>
                    <figcaption>Capivara Flor - R$40</figcaption>
                </figure> 
            </section>
            <section class="column">
                <figure>
                    <img src="https://m.media-amazon.com/images/I/71OTY3w0oqL._UF894,1000_QL80_.jpg" alt="Capivara Pão"><br>
                    <figcaption>Capivara Pão - R$40</figcaption>
                </figure> 
            </section>
            <section class="column">
                <figure>
                    <img src="https://hugmania.com.br/cdn/shop/files/BrinquedodePeluciadeCapivara_9.jpg?v=1717605548" alt="Capivara Mochila de Tartaruga"><br>
                    <figcaption>Capivara Mochila de Tartaruga - R$40</figcaption>
                </figure> 
            </section>
            <section class="column">
                <figure>
                    <img src="https://m.media-amazon.com/images/I/71QE0apTcpL._AC_UF894,1000_QL80_.jpg" alt="Capivara Copo Chapéu Maçã"><br>
                    <figcaption>Capivara Copo Chapéu Maçã - R$45</figcaption>
                </figure> 
            </section>
            <section class="column">
                <figure>
                    <img src="https://images.tcdn.com.br/img/img_prod/460977/pelucia_capivara_com_touca_de_unicornio_22_cm_mkp_137617_1_948c7f6a3d06488cf7a29b5bb7b5752e.jpg" alt="Capivara Copo Chapéu Unicórnio"><br>
                    <figcaption>Capivara Copo Chapéu Unicórnio - R$45</figcaption>
                </figure> 
            </section>
            <section class="column">
                <figure>
                    <img src="https://images.tcdn.com.br/img/img_prod/460977/pelucia_capivara_com_touca_de_coelho_22_cm_mkp_137619_1_c4587646b52921aee5ec8441abf301e7.jpg" alt="Capivara Copo Chapéu Coelho"><br>
                    <figcaption>Capivara Copo Chapéu Coelho - R$45</figcaption>
                </figure> 
            </section>
        </div>
    </main>
    <footer>
        <p>Loja de Pelucias. Todos os direitos reservados.&copy;</p>
    </footer>
@endsection



