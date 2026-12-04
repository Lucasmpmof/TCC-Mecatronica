@extends('layout.site')

@section('content')
    <section class="page-title" style="background-image: url('{{ asset('davilla/images/img/fundo.jpg') }}');">
        <div class="auto-container">
            <h1>Sobre</h1>
        </div>
    </section>

    <style>
        .sara-about { color:#4b4342; padding:58px 0 70px; }
        .sara-about .auto-container { max-width:1160px; }
        .sara-about__intro { margin:0 auto 38px; max-width:800px; text-align:center; }
        .sara-about__eyebrow { color:#299b97; font-size:12px; font-weight:700; letter-spacing:1.5px; text-transform:uppercase; }
        .sara-about__intro h2 { color:#4b4342; font-family:'Merienda One',cursive; font-size:32px; margin:9px 0 14px; }
        .sara-about__intro p { color:#6d6260; font-size:16px; line-height:1.8; margin:0; }
        .sara-about__steps { margin-bottom:36px; }
        .sara-about__card { background:#fff; border:1px solid #f0e8e7; border-radius:14px; box-shadow:0 8px 26px #4b43420b; height:100%; padding:22px; }
        .sara-about__number { align-items:center; background:#e8f8f7; border-radius:50%; color:#258d89; display:flex; font-size:14px; font-weight:700; height:38px; justify-content:center; margin-bottom:14px; width:38px; }
        .sara-about__card h3 { color:#4b4342; font-size:18px; margin:0 0 9px; }
        .sara-about__card p { color:#756a68; font-size:14px; line-height:1.7; margin:0; }
        .sara-about__panel { background:#fff8f8; border-radius:14px; margin-top:24px; padding:26px 28px; }
        .sara-about__panel h3 { color:#4b4342; font-family:'Merienda One',cursive; font-size:21px; margin:0 0 12px; }
        .sara-about__panel p { color:#6d6260; line-height:1.75; margin:0; }
        .sara-about__colors { display:flex; flex-wrap:wrap; gap:10px; margin-top:16px; }
        .sara-about__color { border-radius:20px; font-size:13px; font-weight:700; padding:8px 14px; }
        .sara-about__color--blue { background:#e9f2ff; color:#1761a8; }
        .sara-about__color--red { background:#ffeded; color:#a53838; }
        .sara-about__color--green { background:#eaf7ee; color:#287347; }
        .sara-about__integration { background:#edf8fa; border-left:4px solid #5fcac7; border-radius:8px; margin-top:20px; padding:16px 18px; }
        .sara-about__integration strong { color:#315e63; display:block; margin-bottom:5px; }
        .sara-about__integration p { color:#456b70; font-size:14px; margin:0; }
        @media (max-width:767px) {
            .sara-about { padding:40px 0 52px; }
            .sara-about__intro h2 { font-size:26px; }
            .sara-about__panel { padding:21px; }
        }
    </style>

    <section class="sara-about">
        <div class="auto-container">
            <div class="sara-about__intro">
                <span class="sara-about__eyebrow">Conheça nossos produtos</span>
                <h2>Sabores para compartilhar</h2>
                <p>
                    Conheça nossos doces e bebidas, descubra seus favoritos e faça seu pedido pelo cardápio.
                </p>
            </div>

            <div class="row sara-about__steps">
                <div class="col-lg-3 col-md-6 mb-3">
                    <article class="sara-about__card">
                        <span class="sara-about__number">1</span>
                        <h3>Explore</h3>
                        <p>Conheça as opções disponíveis no nosso cardápio.</p>
                    </article>
                </div>
                <div class="col-lg-3 col-md-6 mb-3">
                    <article class="sara-about__card">
                        <span class="sara-about__number">2</span>
                        <h3>Escolha</h3>
                        <p>Veja os detalhes e escolha seu produto favorito.</p>
                    </article>
                </div>
                <div class="col-lg-3 col-md-6 mb-3">
                    <article class="sara-about__card">
                        <span class="sara-about__number">3</span>
                        <h3>Peça</h3>
                        <p>Faça seu pedido diretamente pela página do produto.</p>
                    </article>
                </div>
                <div class="col-lg-3 col-md-6 mb-3">
                    <article class="sara-about__card">
                        <span class="sara-about__number">4</span>
                        <h3>Acompanhe</h3>
                        <p>Confira a confirmação exibida na tela após o pedido.</p>
                    </article>
                </div>
            </div>

            <div class="sara-about__panel">
                <h3>Encontre seu sabor favorito</h3>
                <p>Explore as opções e escolha um produto para o seu próximo momento especial.</p>
                <a href="{{ route('cardapio.index') }}" class="theme-btn btn-style-two regular"><span></span>Ver cardápio<span></span></a>
            </div>

            <div class="sara-about__panel">
                <h3>Pedidos pelo site</h3>
                <p>
                    Veja os produtos disponíveis e envie seu pedido diretamente pela página escolhida.
                </p>
            </div>
        </div>
    </section>
@endsection
