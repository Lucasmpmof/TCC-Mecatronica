<div class="modal fade" id="modalNovoProduto" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Cadastro de Produto</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form method="POST" action="{{ route('admin.produto.store') }}" enctype="multipart/form-data">
          @csrf
          <div class="card-body">
            <div class="mb-3">
              <label for="nome_produto" class="form-label">Nome</label>
              <input type="text" class="form-control" id="nome_produto" name="nome_produto" aria-describedby="alerta-nome_produto" Required>
              <div id="alerta-nome_produto" class="form-text">
                Informe o nome do produto
              </div>
            </div>

            <div class="mb-3">
              <label for="descricao_produto" class="form-label">Descrição</label>
              <textarea class="form-control" id="descricao_produto" rows="3" aria-describedby="alerta-descricao" name="descricao_produto" Required></textarea>
              <div id="alerta-descricao" class="form-text">
                Descrição do produto
              </div>
            </div>

            <div class="mb-3">
              <label for="foto_produto" class="form-label">Foto</label>
              <textarea class="form-control" id="foto_produto" rows="1" aria-describedby="alerta-foto" name="foto_produto" Required></textarea>
              <div id="alerta-foto_produto" class="form-text">
                Foto do produto
              </div>
            </div>

            <div class="mb-3">
              <div class="row">
                <div class="col-6">
                  <label for="nome_produto" class="form-label">Ordem</label>
                  <input type="number" class="form-control" id="ordem_produto" name="ordem_produto" aria-describedby="alerta-ordem_produto" Required>
                  <div id="alerta-ordem_produto" class="form-text">
                    Informe a ordem da produto
                  </div>
                </div>

                <div class="mb-3">
                  <div class="row">
                    <div class="col-6">
                      <label for="valor_produto" class="form-label">Valor</label>
                      <input type="number" class="form-control" id="valor_produto" name="valor_produto" aria-describedby="alerta-ordem_produto" Required>
                      <div id="alerta-valor_produto" class="form-text">
                        Informe o valor do produto
                      </div>
                    </div>

                    <div class="col-6">
                      <label for="nome_produto" class="form-label">Status</label>
                      <select class="form-select" aria-label="Selecione uma opção" aria-describedby="alerta-ordem_produto" name="status_produto" Required>
                        <option selected>Selecione uma opção</option>
                        <option value="ATIVO">ATIVO</option>
                        <option value="INATIVO">INATIVO</option>
                      </select>
                      <div id="alerta-status_produto" class="form-text">
                        Informe o status da produto
                      </div>
                    </div>

                    <div class="col-6">
                      <label for="tamanho_produto" class="form-label">Tamanho</label>
                      <select class="form-select" aria-label="Selecione uma opção" aria-describedby="alerta-tamanho_produto" name="tamanho_produto" Required>
                        <option selected>Selecione uma opção</option>
                        <option value="Grande">Grande</option>
                        <option value="Médio">Médio</option>
                        <option value="Pequeno">Pequeno</option>
                      </select>
                      <div id="alerta-tamanho_produto" class="form-text">
                        Informe o tamanho do produto
                      </div>
                    </div>

                    <div class="col-6">
                      <label for="nome_produto" class="form-label">Destaque</label>
                      <select class="form-select" aria-label="Selecione uma opção" aria-describedby="alerta-destaque_produto" name="destaque_produto" Required>
                        <option selected>Selecione uma opção</option>
                        <option value="SIM">SIM</option>
                        <option value="NÃO">NÃO</option>
                      </select>
                      <div id="alerta-destaque_produto" class="form-text">
                        Informe o destaque do produto
                      </div>
                    </div>
                  </div>
                </div>

                <div class="col-6">
                  <label for="nome_produto" class="form-label">Unidade de medida</label>
                  <select class="form-select" aria-label="Selecione uma opção" aria-describedby="alerta-ordem_produto" name="unid_med_produto" Required>
                    <option selected>Selecione uma opção</option>
                    <option value="CX">CX</option>
                    <option value="FT">FT</option>
                    <option value="UN">UN</option>
                    <option value="ML">ML</option>
                  </select>
                  <div id="alerta-ordem_produto" class="form-text">
                    Unidade de medida do produto
                  </div>
                </div>

                <div class="modal-footer mb-3 btn-modal">
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                  <button type="submit" class="btn btn-primary">Salvar produto</button>
                </div>
              </div>


        </form>

      </div>
    </div>
  </div>
</div>