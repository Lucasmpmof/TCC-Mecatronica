@extends('layout.admin')

@section('title', 'Produto | Confeitaria Dashboard')

@section('pg-titulo', 'Produto')

@section('link-topo', 'Produto')

@section('content')

<div class="app-content">
    <div class="container-fluid">
        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif
        <div class="dv-page-intro">
            <div>
                <span class="dv-eyebrow">CATÁLOGO</span>
                <h1>Seus produtos</h1>
                <p>Gerencie o cardápio e a associação interna de cada produto.</p>
            </div>
                <button type="button" class="btn btn-primary dv-main-action" data-bs-toggle="modal" data-bs-target="#modalNovoProduto">
                    <i class="bi bi-plus-lg"></i>
                    Cadastrar produto
                </button>
        </div>

        <div class="dv-summary-grid">
            <div class="dv-summary-card">
                <span class="dv-summary-icon dv-summary-icon-teal"><i class="bi bi-cake2"></i></span>
                <div><strong>{{ $produtos->count() }}</strong><small>Total de produtos</small></div>
            </div>
            <div class="dv-summary-card">
                <span class="dv-summary-icon dv-summary-icon-green"><i class="bi bi-check2-circle"></i></span>
                <div><strong>{{ $produtos->where('status_produto', 'ATIVO')->count() }}</strong><small>Produtos ativos</small></div>
            </div>
            <div class="dv-summary-card">
                <span class="dv-summary-icon dv-summary-icon-pink"><i class="bi bi-star"></i></span>
                <div><strong>{{ $produtos->where('destaque_produto', 'SIM')->count() }}</strong><small>Em destaque</small></div>
            </div>
        </div>

        <div class="row">

            <div class="card dv-management-card">
                <div class="card-header">
                    <div>
                        <h3 class="card-title">Todos os produtos</h3>
                        <p class="dv-card-subtitle">Mantenha as informações do cardápio atualizadas.</p>
                    </div>
                    <span class="dv-record-count">{{ $produtos->count() }} registros</span>
                </div>
                <!-- /.card-header

                Columns:
                    id_produto
                    nome_produto
                    slug_produto
                    id_categoria
                    descricao_produto
                    tamanho_produto
                    unid_med_produto
                    valor_produto
                    foto_produto
                    status_produto
                    destaque_produto
                    ordem_produto

                -->
                <div class="card-body p-0">
                    <div class="table-responsive">
                    <table class="table table-striped dv-data-table dv-product-table">
                        <thead>
                            <tr>
                                <th style="width: 90px;">Foto</th>
                                <th>Produto</th>
                                <th>Cor</th>
                                <th>Tamanho</th>
                                <th>Unid. Medida</th>
                                <th>Valor</th>
                                <th>Destaque</th>
                                <th>Status</th>
                                <th class="text-end" style="width: 165px">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($produtos as $linha)
                            <tr class="align-middle">
                                <td>
                                    <a href="{{ asset('davilla/images/'. $linha->foto_produto) }}"data-lightbox="galeria">
                                        <img src="{{ asset('davilla/images/'. $linha->foto_produto) }}" class="img-thumbnail" alt=" {{ $linha->nome_produto }}" data-lightbox="roadtrip">
                                    </a>
                                </td>
                                <td>
                                    <div class="tblProduto">
                                        <div class="tituloProduto">
                                            {{ $linha->nome_produto }}
                                        </div>
                                        <div class="descProduto">
                                            {{ $linha->descricao_produto }}
                                        </div>
                                    </div>

                                </td>
                                                                <td>
                                    <span class="badge" style="background-color: {{ ['AZUL' => '#1677d2', 'VERMELHO' => '#dc3545', 'VERDE' => '#198754'][$linha->cor_produto] ?? '#6c757d' }}">
                                        {{ $cores[$linha->cor_produto] ?? 'Não configurado' }}
                                    </span>
                                </td>
                                <td>{{ $linha->tamanho_produto }}</td>
                                <td>{{ $linha->unid_med_produto }}</td>
                                <td>
                                    @if ($linha->valor_produto > 0)
                                        <strong class="dv-product-price">R$ {{ number_format($linha->valor_produto, 2, ',', '.') }}</strong>
                                    @else
                                        <span class="dv-muted-label">Protótipo S.A.R.A.</span>
                                    @endif
                                </td>
                                <td>
                                    @if($linha->destaque_produto === 'SIM')
                                    <span class="dv-highlight"><i class="bi bi-star-fill"></i> Destaque</span>
                                    @else
                                    <span class="dv-muted-label">Normal</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="dv-actions">

                                    @if($linha->status_produto === 'ATIVO')
                                    <span class="badge text-bg-success">Ativo</span>
                                    @else
                                    <span class="badge text-bg-danger">Inativo</span>
                                    @endif
                                </td>
                                <td>

                                    <!-- Editar produto -->
                                    <button type="button" class="btn btn-light dv-icon-action dv-edit-action" data-bs-toggle="modal" data-bs-target="#modalEditarProduto{{ $linha->id_produto }}" title="Editar produto" aria-label="Editar produto">
                                        <i class="bi bi-pencil"></i>
                                    </button>

                                    @include('admin.produto.modal.editar', ['produto' => $linha])

                                    <!-- Desativar produto -->
                                    @if ($linha->status_produto === 'ATIVO')
                                    <form action="{{ route('admin.produto.desativar', $linha->id_produto) }} " method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-light dv-icon-action dv-disable-action" title="Desativar produto" aria-label="Desativar produto">
                                            <i class="bi bi-eye-slash"></i>
                                        </button>
                                    </form>
                                    @else

                                    <!-- Ativar produto -->
                                    <form action="{{ route('admin.produto.ativar', $linha->id_produto) }} " method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-light dv-icon-action dv-enable-action" title="Ativar produto" aria-label="Ativar produto">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                    </form>
                                    @endif
                                    </div>

                                </td>
                            </tr>
                            @empty
                            <tr class="dv-empty-row">
                                <td colspan="8">
                                    <i class="bi bi-cake2"></i>
                                    <strong>Nenhum produto cadastrado</strong>
                                    <span>Adicione o primeiro produto para começar a montar o cardápio.</span>
                                </td>
                            </tr>
                            @endforelse

                        </tbody>
                    </table>
                    </div>
                </div>
                <!-- /.card-body -->
            </div>


        </div>
    </div>
</div>


@include('admin.produto.modal.criar')

@endsection
