<div class="modal fade" id="modalEditarProduto{{ $produto->id_produto}}" tabindex="-1" aria-labelledby="modalEditarProdutoLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalEditarProdutoLabel">Editar Produto</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form method="POST" action="{{ route('admin.produto.update', $produto->id_produto) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="nome_produto" class="form-label">Nome</label>
                                <input type="text" class="form-control" id="nome_produto" name="nome_produto" aria-describedby="alerta-nome_produto" required value="{{ $produto->nome_produto }}">
                                <div id="alerta-nome_produto" class="form-text">
                                    Informe o nome do produto
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="cor_produto" class="form-label">Compartimento interno</label>
                                <select class="form-select" id="cor_produto" name="cor_produto">
                                    <option value="">Não configurado</option>
                                    @foreach ($cores as $valor => $nome)
                                        <option value="{{ $valor }}" @selected($produto->cor_produto === $valor)>{{ $nome }}</option>
                                    @endforeach
                                </select>
                                <div class="form-text">Defina a cor do compartimento após confirmar a montagem. Sem associação o item não recebe pedidos.</div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="id_categoria" class="form-label">Categoria</label>
                                <select class="form-select" id="id_categoria" name="id_categoria" aria-describedby="alerta-id_categoria" required>
                                    <option value="">Selecione uma categoria</option>

                                    @foreach ($categoria as $cat)

                                        <option value="{{ $cat->id_categoria }}" @selected($produto->id_categoria === $cat->id_categoria)>{{ $cat->nome_categoria }}</option>
                                    @endforeach
                                </select>
                                <div id="alerta-id_categoria" class="form-text">
                                    Informe a categoria do produto
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="foto_produto" class="form-label">Foto</label>
                                <input type="file" class="form-control" id="foto_produto" name="foto_produto" aria-describedby="alerta-foto_produto" accept="image/png,image/jpeg,image/webp">
                                <div id="alerta-foto_produto" class="form-text">
                                    Selecione a foto do produto
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="descricao_produto" class="form-label">Descrição</label>
                            <textarea class="form-control textarea-xzycode" id="descricao_produto" rows="3" aria-describedby="alerta-descricao_produto" name="descricao_produto" required>{{ $produto->descricao_produto }}</textarea>
                            <div id="alerta-descricao_produto" class="form-text">
                                Descrição do produto
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="tamanho_produto" class="form-label">Tamanho</label>
                                <input type="text" class="form-control" id="tamanho_produto" name="tamanho_produto" aria-describedby="alerta-tamanho_produto" required value="{{ $produto->tamanho_produto }}">
                                <div id="alerta-tamanho_produto" class="form-text">
                                    Informe o tamanho
                                </div>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="unid_med_produto" class="form-label">Unidade de medida</label>
                                <input type="text" class="form-control" id="unid_med_produto" name="unid_med_produto" aria-describedby="alerta-unid_med_produto" required value="{{ $produto->unid_med_produto }}">
                                <div id="alerta-unid_med_produto" class="form-text">
                                    Informe a unidade
                                </div>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="valor_produto" class="form-label">Valor</label>
                                <input type="number" step="0.01" min="0" class="form-control" id="valor_produto" name="valor_produto" aria-describedby="alerta-valor_produto" required value="{{ $produto->valor_produto }}">
                                <div id="alerta-valor_produto" class="form-text">
                                    Informe o valor
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="ordem_produto" class="form-label">Ordem</label>
                                <input type="number" class="form-control" id="ordem_produto" name="ordem_produto" aria-describedby="alerta-ordem_produto" required value="{{ $produto->ordem_produto }}">
                                <div id="alerta-ordem_produto" class="form-text">
                                    Informe a ordem do produto
                                </div>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="status_produto" class="form-label">Status</label>
                                <select class="form-select" id="status_produto" name="status_produto" aria-describedby="alerta-status_produto" required>
                                    <option value="">Selecione uma opção</option>
                                    <option value="ATIVO" @selected($produto->status_produto === 'ATIVO')>ATIVO</option>
                                    <option value="INATIVO" @selected($produto->status_produto === 'INATIVO')>INATIVO</option>
                                </select>
                                <div id="alerta-status_produto" class="form-text">
                                    Informe o status do produto
                                </div>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="destaque_produto" class="form-label">Destaque</label>
                                <select class="form-select" id="destaque_produto" name="destaque_produto" aria-describedby="alerta-destaque_produto" required>
                                    <option value="">Selecione uma opção</option>
                                    <option value="SIM" @selected($produto->destaque_produto === 'SIM')>SIM</option>
                                    <option value="NAO" @selected($produto->destaque_produto === 'NAO')>NÃO</option>
                                </select>
                                <div id="alerta-destaque_produto" class="form-text">
                                    Informe se o produto é destaque
                                </div>
                            </div>
                        </div>

                        <div class="modal-footer mb-3 btn-modal">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-primary">Salvar Produto</button>
                        </div>
                    </div>
                </form>

      </div>
    </div>
  </div>
</div>
