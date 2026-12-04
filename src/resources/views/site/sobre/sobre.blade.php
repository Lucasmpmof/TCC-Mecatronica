@extends('layout.site')

@section('content')
    <section class="page-title" style="background-image: url('{{ asset('davilla/images/img/fundo.jpg') }}');">
        <div class="auto-container">
            <h1>Sobre o projeto</h1>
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
                <span class="sara-about__eyebrow">Projeto integrador</span>
                <h2>Triagem automatizada por cores</h2>
                <p>
                    O S.A.R.A. é um protótipo que combina um pedido feito pelo site com sensores e mecanismos
                    físicos para identificar a cor de um objeto e direcioná-lo à caixa correspondente.
                    A proposta aproxima desenvolvimento web, eletrônica e automação em um único fluxo.
                </p>
            </div>

            <div class="row sara-about__steps">
                <div class="col-lg-3 col-md-6 mb-3">
                    <article class="sara-about__card">
                        <span class="sara-about__number">1</span>
                        <h3>Solicitação</h3>
                        <p>O visitante escolhe uma das caixas e clica em “Adicionar à triagem”. O site registra o pedido e sua cor de destino.</p>
                    </article>
                </div>
                <div class="col-lg-3 col-md-6 mb-3">
                    <article class="sara-about__card">
                        <span class="sara-about__number">2</span>
                        <h3>Identificação</h3>
                        <p>O sensor TCS3200 faz a leitura RGB do objeto. O sistema compara a cor identificada com a solicitada.</p>
                    </article>
                </div>
                <div class="col-lg-3 col-md-6 mb-3">
                    <article class="sara-about__card">
                        <span class="sara-about__number">3</span>
                        <h3>Direcionamento</h3>
                        <p>O ESP32 coordena o mecanismo físico, formado pela esteira e pelo braço automatizado, para separar o objeto.</p>
                    </article>
                </div>
                <div class="col-lg-3 col-md-6 mb-3">
                    <article class="sara-about__card">
                        <span class="sara-about__number">4</span>
                        <h3>Confirmação</h3>
                        <p>Ao detectar a queda na caixa, o sensor envia a etapa concluída. O painel administrativo atualiza o pedido e mostra um aviso.</p>
                    </article>
                </div>
            </div>

            <div class="sara-about__panel">
                <h3>Três destinos de triagem</h3>
                <p>Cada produto representa uma das cores usadas pelo protótipo e encaminha o objeto para a caixa correspondente.</p>
                <div class="sara-about__colors" aria-label="Cores de destino">
                    <span class="sara-about__color sara-about__color--blue">Azul</span>
                    <span class="sara-about__color sara-about__color--red">Vermelho</span>
                    <span class="sara-about__color sara-about__color--green">Verde</span>
                </div>
            </div>

            <div class="sara-about__panel">
                <h3>Componentes do projeto</h3>
                <p>
                    A aplicação web e o painel administrativo registram os pedidos e acompanham as etapas.
                    Na parte física, o ESP32, o sensor TCS3200, a esteira, o braço automatizado e o sensor da caixa
                    compõem o processo de identificação e separação.
                </p>
                <div class="sara-about__integration">
                    <strong>Integração com Firebase em preparação</strong>
                    <p>
                        O site e a API já definem o formato dos pedidos e eventos. A conexão efetiva ainda depende
                        da configuração do serviço Firebase e da ponte que encaminhará os eventos do dispositivo ao servidor.
                    </p>
                </div>
            </div>
        </div>
    </section>
@endsection