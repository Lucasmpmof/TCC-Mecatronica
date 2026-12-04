<style>
    .sara-info-section { background:#f9f6f5; padding:88px 0 92px; }
    .sara-info-section .auto-container { max-width:1180px; }
    .sara-info-section .sec-title { margin-bottom:38px; }
    .sara-info-section .sec-title p { color:#716563; margin:12px auto 0; max-width:720px; }
    .sara-info-grid { row-gap:22px; }
    .sara-info-card { background:#fff; border:1px solid #eee5e4; border-radius:14px; box-shadow:0 8px 24px #4b43420d; height:100%; overflow:hidden; }
    .sara-info-card summary { align-items:center; cursor:pointer; display:flex; gap:14px; list-style:none; min-height:100px; padding:20px; }
    .sara-info-card summary::-webkit-details-marker { display:none; }
    .sara-info-card summary::marker { content:''; }
    .sara-info-card__icon { align-items:center; background:#e8f8f7; border-radius:50%; color:#258d89; display:flex; flex:0 0 44px; font-size:18px; height:44px; justify-content:center; }
    .sara-info-card__heading { color:#4b4342; display:flex; flex:1; flex-direction:column; gap:5px; }
    .sara-info-card__heading strong { font-size:17px; }
    .sara-info-card__heading small { color:#827674; font-size:12px; }
    .sara-info-card__toggle-icon { color:#299b97; font-size:14px; transition:transform .2s ease; }
    .sara-info-card[open] .sara-info-card__toggle-icon { transform:rotate(45deg); }
    .sara-info-card__details { border-top:1px solid #f0e9e8; color:#6d6260; font-size:14px; line-height:1.75; padding:17px 20px 21px; }
    .sara-info-card__details p { margin:0; }
    .sara-info-card__details strong { color:#4b4342; }
    .sara-info-note { background:#eaf7f7; border-left:4px solid #5fcac7; border-radius:8px; color:#456b70; font-size:14px; line-height:1.7; margin:28px auto 0; max-width:940px; padding:16px 19px; }
    .sara-info-note strong { color:#315e63; }
    @media (max-width:767px) {
        .sara-info-section { padding:58px 0 64px; }
        .sara-info-section .sec-title { margin-bottom:28px; }
        .sara-info-card summary { min-height:84px; padding:17px; }
        .sara-info-card__details { padding:15px 17px 18px; }
    }
</style>

<section class="sara-info-section" id="sara-informacoes">
    <div class="auto-container">
        <div class="sec-title text-center">
            <div class="divider"><img src="{{ asset('davilla/images/icons/divider_1.png') }}" alt=""></div>
            <span class="sub-title">Apresentação do TCC</span>
            <h2>Conheça o S.A.R.A.</h2>
            <p>Abra os cards para ver o objetivo, os componentes e as etapas da triagem automatizada por cores.</p>
        </div>

        <div class="row justify-content-center sara-info-grid">
            <div class="col-lg-4 col-md-6">
                <details class="sara-info-card">
                    <summary>
                        <span class="sara-info-card__icon" aria-hidden="true"><i class="fa fa-bullseye"></i></span>
                        <span class="sara-info-card__heading"><strong>Objetivo do projeto</strong><small>O que o protótipo demonstra</small></span>
                        <i class="fa fa-plus sara-info-card__toggle-icon" aria-hidden="true"></i>
                    </summary>
                    <div class="sara-info-card__details">
                        <p>Automatizar a separação de objetos conforme a cor e demonstrar como um pedido feito no site pode iniciar um processo que combina software, sensores e mecanismos físicos.</p>
                    </div>
                </details>
            </div>

            <div class="col-lg-4 col-md-6">
                <details class="sara-info-card">
                    <summary>
                        <span class="sara-info-card__icon" aria-hidden="true"><i class="fa fa-microchip"></i></span>
                        <span class="sara-info-card__heading"><strong>Componentes físicos</strong><small>Leitura, controle e movimentação</small></span>
                        <i class="fa fa-plus sara-info-card__toggle-icon" aria-hidden="true"></i>
                    </summary>
                    <div class="sara-info-card__details">
                        <p>O protótipo reúne o <strong>ESP32</strong>, o sensor de cor <strong>TCS3200</strong>, uma esteira, um braço automatizado e o sensor que confirma a chegada do objeto à caixa.</p>
                    </div>
                </details>
            </div>

            <div class="col-lg-4 col-md-6">
                <details class="sara-info-card">
                    <summary>
                        <span class="sara-info-card__icon" aria-hidden="true"><i class="fa fa-eye"></i></span>
                        <span class="sara-info-card__heading"><strong>Identificação por cor</strong><small>Três destinos de triagem</small></span>
                        <i class="fa fa-plus sara-info-card__toggle-icon" aria-hidden="true"></i>
                    </summary>
                    <div class="sara-info-card__details">
                        <p>O TCS3200 faz a leitura da cor do objeto. O sistema trabalha com três destinos: <strong>azul, vermelho e verde</strong>, cada um ligado a uma caixa do protótipo.</p>
                    </div>
                </details>
            </div>

            <div class="col-lg-4 col-md-6">
                <details class="sara-info-card">
                    <summary>
                        <span class="sara-info-card__icon" aria-hidden="true"><i class="fa fa-random"></i></span>
                        <span class="sara-info-card__heading"><strong>Etapas do processo</strong><small>Do pedido à caixa</small></span>
                        <i class="fa fa-plus sara-info-card__toggle-icon" aria-hidden="true"></i>
                    </summary>
                    <div class="sara-info-card__details">
                        <p>O pedido entra na fila, o objeto é detectado, sua cor é identificada e o mecanismo o direciona. A queda na caixa confirma a conclusão da solicitação.</p>
                    </div>
                </details>
            </div>

            <div class="col-lg-4 col-md-6">
                <details class="sara-info-card">
                    <summary>
                        <span class="sara-info-card__icon" aria-hidden="true"><i class="fa fa-desktop"></i></span>
                        <span class="sara-info-card__heading"><strong>Site e painel admin</strong><small>Acompanhamento dos pedidos</small></span>
                        <i class="fa fa-plus sara-info-card__toggle-icon" aria-hidden="true"></i>
                    </summary>
                    <div class="sara-info-card__details">
                        <p>A aplicação Laravel registra a caixa escolhida no banco. No painel administrativo, cada solicitação mostra a etapa atual; quando a queda é confirmada, aparece uma notificação.</p>
                    </div>
                </details>
            </div>

            <div class="col-lg-4 col-md-6">
                <details class="sara-info-card">
                    <summary>
                        <span class="sara-info-card__icon" aria-hidden="true"><i class="fa fa-cloud"></i></span>
                        <span class="sara-info-card__heading"><strong>Integração Firebase</strong><small>Próxima etapa de integração</small></span>
                        <i class="fa fa-plus sara-info-card__toggle-icon" aria-hidden="true"></i>
                    </summary>
                    <div class="sara-info-card__details">
                        <p>O site e a API já definem como receber os eventos. A conexão efetiva ainda depende da configuração do Firebase e do serviço que encaminhará os eventos do ESP32 ao servidor.</p>
                    </div>
                </details>
            </div>
        </div>

        <div class="sara-info-note">
            <strong>Para a apresentação:</strong> o S.A.R.A. demonstra a integração entre uma aplicação web, leitura de cor e automação física. O formato dos pedidos e eventos já está definido; a integração com Firebase ainda precisa ser configurada e conectada.
        </div>
    </div>
</section>
