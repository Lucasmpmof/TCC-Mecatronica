@extends('layout.admin')

@section('title', 'Visão geral | Confeitaria DaVilla')
@section('pg-titulo', 'Visão geral')
@section('link-topo', 'Visão geral')

@section('content')
<div class="dv-preview">
    <div class="dv-container">
        <div class="dv-welcome">
            <div>
                <span class="dv-eyebrow">PAINEL DAVILLA</span>
                <h1>Olá, {{ auth('admin')->user()->nome_usuario }}!</h1>
                <p>Acompanhe o catálogo e mantenha o cardápio sempre pronto para seus clientes.</p>
            </div>
            <a class="dv-primary-action" href="{{ route('admin.produto.index') }}">
                <i class="bi bi-plus-lg"></i>
                Ver catálogo
            </a>
        </div>

        <div class="dv-metrics">
            <a class="dv-metric dv-metric-teal" href="{{ route('admin.produto.index') }}">
                <span class="dv-metric-icon"><i class="bi bi-cake2"></i></span>
                <span><strong>{{ $metricas['produtosAtivos'] }}</strong><small>Produtos ativos</small></span>
            </a>
            <a class="dv-metric dv-metric-pink" href="{{ route('admin.categoria.index') }}">
                <span class="dv-metric-icon"><i class="bi bi-grid"></i></span>
                <span><strong>{{ $metricas['categoriasAtivas'] }}</strong><small>Categorias ativas</small></span>
            </a>
            <a class="dv-metric dv-metric-green" href="{{ route('admin.produto.index') }}">
                <span class="dv-metric-icon"><i class="bi bi-star"></i></span>
                <span><strong>{{ $metricas['produtosDestaque'] }}</strong><small>Em destaque</small></span>
            </a>
            <a class="dv-metric dv-metric-brown" href="{{ route('admin.produto.index') }}">
                <span class="dv-metric-icon"><i class="bi bi-eye-slash"></i></span>
                <span><strong>{{ $metricas['produtosInativos'] }}</strong><small>Produtos inativos</small></span>
            </a>
        </div>

        <section class="dv-material-card" id="controle-materia-prima" aria-labelledby="dv-material-title">
            <div class="dv-material-heading">
                <div>
                    <span class="dv-eyebrow">SEPARAÇÃO POR COR</span>
                    <h2 id="dv-material-title">Controle da matéria-prima</h2>
                    <p>Destino previsto para cada objeto identificado pelo sensor RGB.</p>
                </div>
                <span class="dv-material-badge"><i class="bi bi-info-circle"></i> Mapeamento do projeto</span>
            </div>
            <div class="dv-bin-grid">
                <div class="dv-bin dv-bin-blue">
                    <span class="dv-bin-dot"></span>
                    <div><strong>Azul</strong><small>Aviso: objeto azul na caixa azul</small></div>
                </div>
                <div class="dv-bin dv-bin-red">
                    <span class="dv-bin-dot"></span>
                    <div><strong>Vermelho</strong><small>Aviso: objeto vermelho na caixa vermelha</small></div>
                </div>
                <div class="dv-bin dv-bin-green">
                    <span class="dv-bin-dot"></span>
                    <div><strong>Verde</strong><small>Aviso: objeto verde na caixa verde</small></div>
                </div>
            </div>
            <p class="dv-note"><i class="bi bi-info-circle"></i> Este painel informa o destino definido no TCC. O aviso automático quando a peça cair depende da integração do ESP32/Firebase com o sistema.</p>
        </section>

        <div class="dv-grid">
            <section class="dv-card dv-products-card">
                <div class="dv-card-heading">
                    <div>
                        <span class="dv-eyebrow">CATÁLOGO</span>
                        <h2>Produtos atualizados recentemente</h2>
                    </div>
                    <a href="{{ route('admin.produto.index') }}">Ver todos <i class="bi bi-arrow-right"></i></a>
                </div>

                @forelse($produtosRecentes as $produto)
                    <div class="dv-product-row">
                        <div class="dv-product-image">
                            @if($produto->foto_produto)
                                <img src="{{ asset('davilla/images/' . $produto->foto_produto) }}" alt="{{ $produto->nome_produto }}">
                            @else
                                <i class="bi bi-image"></i>
                            @endif
                        </div>
                        <div class="dv-product-info">
                            <strong>{{ $produto->nome_produto }}</strong>
                            <small>{{ $produto->CategoriaProduto?->nome_categoria ?? 'Sem categoria' }}</small>
                        </div>
                        <span class="dv-status {{ $produto->status_produto === 'ATIVO' ? 'is-active' : 'is-inactive' }}">
                            {{ $produto->status_produto === 'ATIVO' ? 'Ativo' : 'Inativo' }}
                        </span>
                        <strong class="dv-price">Caixa {{ ucfirst(strtolower($produto->cor_produto)) }}</strong>
                    </div>
                @empty
                    <div class="dv-empty">
                        <i class="bi bi-cake2"></i>
                        <p>Nenhum produto cadastrado ainda.</p>
                        <a href="{{ route('admin.produto.index') }}">Cadastrar primeiro produto</a>
                    </div>
                @endforelse
            </section>

            <section class="dv-card dv-shortcuts-card">
                <span class="dv-eyebrow">ACESSO RÁPIDO</span>
                <h2>O que você quer fazer?</h2>
                <a class="dv-shortcut" href="{{ route('admin.produto.index') }}">
                    <span><i class="bi bi-plus-circle"></i></span>
                    <div><strong>Ver catálogo de cores</strong><small>Confira as três caixas por cor</small></div>
                    <i class="bi bi-chevron-right"></i>
                </a>
                <a class="dv-shortcut" href="{{ route('admin.categoria.index') }}">
                    <span><i class="bi bi-collection"></i></span>
                    <div><strong>Organizar categorias</strong><small>{{ $metricas['categorias'] }} cadastradas no total</small></div>
                    <i class="bi bi-chevron-right"></i>
                </a>
                <a class="dv-shortcut" href="{{ route('home') }}" target="_blank">
                    <span><i class="bi bi-box-arrow-up-right"></i></span>
                    <div><strong>Ver site público</strong><small>Confira o cardápio como cliente</small></div>
                    <i class="bi bi-chevron-right"></i>
                </a>
            </section>
        </div>

    </div>
</div>
@endsection

@push('plugins')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=ABeeZee&family=Merienda+One&display=swap" rel="stylesheet">
<style>
    .dv-preview { --dv-teal:#5fcac7; --dv-pink:#ff91a4; --dv-green:#82d5af; --dv-brown:#4b4342; --dv-soft:#fff8f8; background:#fffafa; min-height:calc(100vh - 120px); color:var(--dv-brown); font-family:'ABeeZee',sans-serif; padding:28px 0 42px; }
    .dv-container { max-width:1440px; margin:auto; padding:0 24px; }
    .dv-welcome { display:flex; align-items:center; justify-content:space-between; gap:24px; margin-bottom:28px; }
    .dv-eyebrow { color:var(--dv-teal); font-size:11px; font-weight:700; letter-spacing:1.8px; }
    .dv-welcome h1, .dv-card h2 { font-family:'Merienda One',cursive; color:var(--dv-brown); }
    .dv-welcome h1 { font-size:30px; margin:7px 0 5px; }
    .dv-welcome p { margin:0; color:#796d6b; }
    .dv-primary-action { background:var(--dv-pink); border-radius:24px; color:#fff; padding:12px 19px; font-weight:700; text-decoration:none; box-shadow:0 8px 18px #ff91a444; }
    .dv-primary-action:hover { background:var(--dv-brown); color:#fff; }
    .dv-metrics { display:grid; grid-template-columns:repeat(4,1fr); gap:17px; margin-bottom:24px; }
    .dv-metric { align-items:center; background:#fff; border-radius:14px; box-shadow:0 5px 20px #4b43420d; display:flex; gap:14px; padding:19px; text-decoration:none; transition:transform .2s,box-shadow .2s; }
    .dv-metric:hover { box-shadow:0 8px 25px #4b434220; color:var(--dv-brown); transform:translateY(-2px); }
    .dv-metric-icon { align-items:center; border-radius:50%; display:flex; font-size:21px; height:46px; justify-content:center; width:46px; }
    .dv-metric strong { display:block; font-size:25px; line-height:1.1; color:var(--dv-brown); }
    .dv-metric small { color:#827674; font-size:13px; }
    .dv-metric-teal .dv-metric-icon { background:#e4f8f7; color:var(--dv-teal); } .dv-metric-pink .dv-metric-icon { background:#fff0f3; color:var(--dv-pink); } .dv-metric-green .dv-metric-icon { background:#eaf9f1; color:#46b982; } .dv-metric-brown .dv-metric-icon { background:#f1eceb; color:var(--dv-brown); }
    .dv-grid { display:grid; grid-template-columns:minmax(0,1.65fr) minmax(300px,1fr); gap:24px; }
    .dv-card { background:#fff; border-radius:16px; box-shadow:0 5px 20px #4b43420d; padding:24px; }
    .dv-card-heading { align-items:flex-start; display:flex; justify-content:space-between; margin-bottom:16px; }
    .dv-card h2 { font-size:20px; margin:8px 0 0; } .dv-card-heading a { color:var(--dv-teal); font-weight:700; padding-top:8px; text-decoration:none; }
    .dv-product-row { align-items:center; border-top:1px solid #f3eeee; display:flex; gap:14px; padding:13px 0; }
    .dv-product-image { align-items:center; background:#fff3f3; border-radius:10px; color:var(--dv-pink); display:flex; height:52px; justify-content:center; overflow:hidden; width:52px; }
    .dv-product-image img { height:100%; object-fit:cover; width:100%; } .dv-product-info { flex:1; min-width:0; } .dv-product-info strong,.dv-product-info small { display:block; } .dv-product-info strong { color:var(--dv-brown); } .dv-product-info small { color:#918482; margin-top:3px; }
    .dv-status { border-radius:12px; font-size:12px; padding:4px 9px; } .is-active { background:#e8f8ef; color:#299b61; } .is-inactive { background:#f3eeee; color:#8b7e7b; } .dv-price { color:var(--dv-brown); min-width:80px; text-align:right; }
    .dv-shortcuts-card h2 { margin:8px 0 16px; } .dv-shortcut { align-items:center; border-top:1px solid #f3eeee; color:var(--dv-brown); display:flex; gap:12px; padding:13px 0; text-decoration:none; } .dv-shortcut > span { align-items:center; background:#e4f8f7; border-radius:10px; color:var(--dv-teal); display:flex; height:38px; justify-content:center; width:38px; } .dv-shortcut div { flex:1; } .dv-shortcut strong,.dv-shortcut small { display:block; } .dv-shortcut small { color:#918482; font-size:12px; margin-top:2px; } .dv-shortcut > i { color:#c4b8b6; } .dv-shortcut:hover { color:var(--dv-teal); }
    .dv-empty { color:#918482; padding:28px 0; text-align:center; } .dv-empty i { color:var(--dv-pink); font-size:28px; } .dv-empty p { margin:8px 0; } .dv-empty a { color:var(--dv-teal); font-weight:700; }
    .dv-note { align-items:center; background:#fff3f3; border-radius:10px; color:#796d6b; display:flex; font-size:13px; gap:9px; margin-top:24px; padding:13px 16px; } .dv-note i { color:var(--dv-pink); } .dv-note a { color:var(--dv-teal); font-weight:700; }
    .dv-material-card { background:#fff; border-radius:16px; box-shadow:0 5px 20px #4b43420d; margin-bottom:24px; padding:24px; scroll-margin-top:24px; }
    .dv-material-heading { align-items:flex-start; display:flex; gap:16px; justify-content:space-between; margin-bottom:18px; }
    .dv-material-heading h2 { color:var(--dv-brown); font-family:'Merienda One',cursive; font-size:20px; margin:7px 0 4px; }
    .dv-material-heading p { color:#796d6b; margin:0; }
    .dv-material-badge { background:#e4f8f7; border-radius:20px; color:#338d8a; font-size:12px; padding:8px 12px; white-space:nowrap; }
    .dv-bin-grid { display:grid; gap:12px; grid-template-columns:repeat(3,1fr); }
    .dv-bin { align-items:center; border:1px solid #f0eeee; border-radius:12px; display:flex; gap:12px; min-height:76px; padding:14px; }
    .dv-bin-dot { border-radius:50%; height:18px; width:18px; }
    .dv-bin-blue .dv-bin-dot { background:#1677d2; } .dv-bin-red .dv-bin-dot { background:#dc3545; } .dv-bin-green .dv-bin-dot { background:#198754; }
    .dv-bin strong,.dv-bin small { display:block; } .dv-bin strong { color:var(--dv-brown); } .dv-bin small { color:#827674; margin-top:3px; }
    .dv-material-card .dv-note { margin-bottom:0; }
    @media (max-width:900px) { .dv-bin-grid { grid-template-columns:1fr; } .dv-material-heading { flex-direction:column; } .dv-metrics { grid-template-columns:repeat(2,1fr); } .dv-grid { grid-template-columns:1fr; } }
    @media (max-width:576px) { .dv-container { padding:0 14px; } .dv-welcome { align-items:flex-start; flex-direction:column; } .dv-metrics { gap:10px; } .dv-metric { padding:13px; } .dv-metric-icon { height:38px; width:38px; } .dv-metric strong { font-size:20px; } .dv-metric small { font-size:11px; } .dv-card { padding:17px; } .dv-product-row { align-items:flex-start; flex-wrap:wrap; } .dv-status { margin-left:66px; } .dv-price { margin-left:auto; } }
</style>
@endpush
