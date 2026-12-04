@extends('layout.admin')

@section('title', 'Categoria | Confeitaria DaVilla')

@section('pg-titulo', 'Categoria')

@section('link-topo', 'Categoria')

@section('content')

<div class="app-content">
    <div class="container-fluid">
        <div class="dv-page-intro">
            <div>
                <span class="dv-eyebrow">CATÁLOGO</span>
                <h1>Suas categorias</h1>
                <p>Organize os grupos que aparecem no cardápio da DaVilla.</p>
            </div>
            <button type="button" class="btn btn-primary dv-main-action" data-bs-toggle="modal" data-bs-target="#modalNovaCategoria">
                <i class="bi bi-plus-lg"></i>
                Nova categoria
            </button>
        </div>

        <div class="dv-summary-grid">
            <div class="dv-summary-card">
                <span class="dv-summary-icon dv-summary-icon-teal"><i class="bi bi-collection"></i></span>
                <div><strong>{{ $categoria->count() }}</strong><small>Total de categorias</small></div>
            </div>
            <div class="dv-summary-card">
                <span class="dv-summary-icon dv-summary-icon-green"><i class="bi bi-check2-circle"></i></span>
                <div><strong>{{ $categoria->where('status_categoria', 'ATIVO')->count() }}</strong><small>Categorias ativas</small></div>
            </div>
            <div class="dv-summary-card">
                <span class="dv-summary-icon dv-summary-icon-pink"><i class="bi bi-eye-slash"></i></span>
                <div><strong>{{ $categoria->where('status_categoria', 'INATIVO')->count() }}</strong><small>Inativas</small></div>
            </div>
        </div>

        <div class="row">
            @if (session('success'))
            <div class="alert alert-success" id="alertSucesso" role="alert">
                {{ session('success') }}
            </div>
            @endif

            @if ($errors->any())
            <div class="alert alert-danger" id="alertErro" role="alert">
                <strong>Atenção</strong> verifique os campos do formulário.
            </div>
            @endif

            <div class="card dv-management-card">
                <div class="card-header">
                    <div>
                        <h3 class="card-title">Todas as categorias</h3>
                        <p class="dv-card-subtitle">A ordem define como elas aparecem no cardápio.</p>
                    </div>
                    <span class="dv-record-count">{{ $categoria->count() }} registros</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                    <table class="table table-striped dv-data-table">
                        <thead>
                            <tr>
                                <th style="width: 40px">Ordem</th>
                                <th>Categoria</th>
                                <th>Descrição</th>
                                <th>Status</th>
                                <th class="text-end" style="width: 180px">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($categoria as $linha)
                            <tr class="align-middle">
                                <td><span class="dv-order-number">{{ sprintf('%02d', $linha->ordem_categoria) }}</span></td>
                                <td><strong class="dv-table-title">{{ $linha->nome_categoria }}</strong></td>
                                <td><span class="dv-description-cell">{{ $linha->descricao_categoria }}</span></td>
                                <td class="text-end">
                                    <div class="dv-actions">
                                    @if($linha->status_categoria === 'ATIVO')
                                    <span class="badge text-bg-success">Ativo</span>
                                    @else
                                    <span class="badge text-bg-danger">Inativo</span>
                                    @endif
                                </td>
                                <td>

                                    <!-- Editar Categoria -->
                                    <button type="button" class="btn btn-light dv-icon-action dv-edit-action" data-bs-toggle="modal" data-bs-target="#modalEditarCategoria{{ $linha->id_categoria }}" title="Editar categoria" aria-label="Editar categoria">
                                        <i class="bi bi-pencil"></i>
                                    </button>

                                    @include('admin.categoria.modal.editar', ['categorias' => $linha])

                                    <!-- Desativar Categoria -->
                                    @if ($linha->status_categoria === 'ATIVO')
                                    <form action="{{ route('admin.categoria.desativar', $linha->id_categoria) }} " method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-light dv-icon-action dv-disable-action" title="Desativar categoria" aria-label="Desativar categoria">
                                            <i class="bi bi-eye-slash"></i>
                                        </button>
                                    </form>
                                    @else

                                    <!-- Ativar Categoria -->
                                    <form action="{{ route('admin.categoria.ativar', $linha->id_categoria) }} " method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-light dv-icon-action dv-enable-action" title="Ativar categoria" aria-label="Ativar categoria">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                    </form>
                                    @endif
                                    </div>

                                </td>
                            </tr>
                            @empty
                            <tr class="dv-empty-row">
                                <td colspan="5">
                                    <i class="bi bi-collection"></i>
                                    <strong>Nenhuma categoria cadastrada</strong>
                                    <span>Comece criando a primeira categoria do seu cardápio.</span>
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

<script>
    // ALERTA SUCESSO
    setTimeout(function() {

        let alertaSucesso = document.getElementById('alertSucesso');

        if (alertaSucesso) {
            alertaSucesso.style.display = 'none';
        }

    }, 3000); // 3 segundos


    // ALERTA ERRO
    setTimeout(function() {

        let alertaErro = document.getElementById('alertErro');

        if (alertaErro) {
            alertaErro.style.display = 'none';
        }

    }, 3000); // 3 segundos
</script>


@include('admin.categoria.modal.criar')




@endsection
