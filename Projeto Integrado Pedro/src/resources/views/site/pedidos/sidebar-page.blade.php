<div class="sidebar-page-container">
    <div class="auto-container">
        <div class="row clearfix">
            <div class="content-side col-lg-9 col-md-12 col-sm-12">
                <div class="our-shop">
                    <div class="shop-upper-box clearfix">
                        <div class="items-label">
                            Produtos integrados ao ESP32
                        </div>
                    </div>

                    <div id="pedido-feedback" class="alert" style="display: none;"></div>

                    <div class="row clearfix">
                        @forelse ($produtos as $produto)
                            <div class="shop-item col-lg-4 col-md-6 col-sm-12">
                                <div class="inner-box">
                                    <div class="image-box">
                                        <figure class="image">
                                            <img
                                                src="{{ asset('davilla/images/' . $produto->foto_produto) }}"
                                                alt="{{ $produto->nome_produto }}"
                                            >
                                        </figure>
                                        <div class="btn-box">
                                            <button
                                                type="button"
                                                class="theme-btn btn-criar-pedido"
                                                data-produto="{{ $produto->slug_produto }}"
                                            >
                                                Enviar para ESP32
                                            </button>
                                        </div>
                                    </div>
                                    <div class="lower-content">
                                        <h4 class="name">{{ $produto->nome_produto }}</h4>
                                        <div class="price">
                                            R$ {{ number_format($produto->valor_produto, 2, ',', '.') }}
                                        </div>
                                        <div class="mt-2">
                                            <label>
                                                Quantidade
                                                <input
                                                    class="input-quantidade"
                                                    data-produto="{{ $produto->slug_produto }}"
                                                    min="1"
                                                    max="99"
                                                    type="number"
                                                    value="1"
                                                    style="width: 80px;"
                                                >
                                            </label>
                                        </div>
                                        <small>Servo {{ $produto->servo_num }}</small>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <p>Nenhum produto habilitado para automação. Rode o schema de integração.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="sidebar-side sticky-container col-lg-3 col-md-12 col-sm-12">
                <aside class="sidebar theiaStickySidebar">
                    <div class="sticky-sidebar">
                        <div class="sidebar-widget cart-widget">
                            <div class="widget-content">
                                <h3 class="widget-title">Fluxo do pedido</h3>
                                <ol>
                                    <li>Laravel salva no MySQL.</li>
                                    <li>Laravel publica na fila do Firebase.</li>
                                    <li>ESP32 le a fila e aciona o servo.</li>
                                    <li>ESP32 avisa o Laravel quando concluir.</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.querySelectorAll('.btn-criar-pedido').forEach((button) => {
    button.addEventListener('click', async () => {
        const produto = button.dataset.produto;
        const quantidadeInput = document.querySelector(`.input-quantidade[data-produto="${produto}"]`);
        const feedback = document.querySelector('#pedido-feedback');

        feedback.style.display = 'block';
        feedback.className = 'alert alert-info';
        feedback.textContent = 'Enviando pedido...';

        try {
            const response = await fetch('/api/pedidos', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    produto_slug: produto,
                    quantidade: Number(quantidadeInput.value || 1),
                }),
            });

            const data = await response.json();

            if (!response.ok) {
                throw new Error(data.message || 'Falha ao criar pedido');
            }

            feedback.className = 'alert alert-success';
            feedback.textContent = `Pedido ${data.id} criado com status: ${data.status}`;
        } catch (error) {
            feedback.className = 'alert alert-danger';
            feedback.textContent = error.message;
        }
    });
});
</script>
@endpush
