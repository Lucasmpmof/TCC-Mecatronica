    <style>
    .sara-order-form { margin-top:18px; }
    .sara-order-form button { background:#5fcac7; border:0; border-radius:24px; color:#fff; cursor:pointer; font-weight:700; padding:12px 20px; }
    .sara-order-form button:hover { background:#4b4342; }
    .sara-form-error { color:#a33232; font-size:13px; margin:8px 0 0; }
    .sara-order-confirmation { background:#e8f8ef; border-left:4px solid #299b61; border-radius:8px; color:#247c4b; margin-top:14px; padding:12px 15px; }
    .sara-process-card { background:#fff8f8; border-radius:12px; margin:24px 0; padding:22px 24px; }
    .sara-process-card h3 { color:#4b4342; font-size:19px; margin:0 0 12px; }
    .sara-process-card ol { color:#665b59; margin:0; padding-left:21px; }
    .sara-process-card li { margin:7px 0; }
</style>
<!--Sidebar Page Container-->
    <div class="sidebar-page-container">
        <div class="auto-container">
            <div class="row clearfix">

                <!--Content Side-->
                <div class="content-side col-lg-9 col-md-12 col-sm-12">
                    <div class="shop-single">
                        <!-- Product Detail -->
                        <div class="product-details">
                            <!--Basic Details-->
                            <div class="basic-details">
                                <div class="row clearfix">
                                    <div class="image-column col-md-6 col-sm-12">
                                        <figure class="image">
                                            <a href="{{ asset('davilla/images/'. $produto->foto_produto ) }}" class="lightbox-image" title="{{ $produto->nome_produto }}">
                                            <img src="{{ asset('davilla/images/'. $produto->foto_produto) }}" alt="{{ $produto->nome_produto }}"><span class="icon fa fa-search"></span></a>
                                        </figure>
                                    </div>
                                    <div class="info-column col-md-6 col-sm-12">
                                        <div class="details-header">
                                            <h4>{{ $produto->nome_produto }}</h4>

                                            @if ($produto->valor_produto > 0)<div class="item-price">R$ {{ number_format($produto->valor_produto, 2, ',', '.') }}</div>@endif
                                            <div class="text">{{ $produto->descricao_produto }}</div>
                                            @include('site.produto.form-adicionar', ['produto' => $produto])
                                                                                        @if (session('pedido_sara'))
                                                <div class="sara-order-confirmation" role="status">
                                                    Pedido #{{ strtoupper(substr(session('pedido_sara.codigo'), 0, 8)) }} recebido.
                                                </div>
                                            @endif
                                        </div>


                                    </div>
                                </div>
                            </div>
                            <!--Basic Details-->

                            <section class="sara-process-card">
                                <h3>Como pedir</h3>
                                <p>Escolha seu produto e clique em Fazer pedido. Você verá uma confirmação na tela.</p>
                            </section>

                            <!-- Related Products -->
                            <div class="related-products">
                                <div class="sec-title">
                                    <h2>Produtos relacionados</h2>
                                </div>

                                <div class="row clearfix">
                                    <!-- Shop Item -->
                                     @foreach ( $produtosRelacionados as $produtoRelacionado)
                                    <div class="shop-item col-lg-4 col-md-6 col-sm-12">
                                        <div class="inner-box">
                                            <div class="image-box">

                                                <figure class="image">
                                                    <a href="{{ route('cardapio.produto', $produtoRelacionado->slug_produto) }}"><img src="{{ asset('davilla/images/'. $produtoRelacionado->foto_produto) }}" alt="{{ $produtoRelacionado->nome_produto }}"></a>
                                                </figure>
                                                <div class="btn-box">@include('site.produto.form-adicionar', ['produto' => $produtoRelacionado])</div>
                                            </div>
                                            <div class="lower-content">
                                                <h4 class="name"><a href="{{ route('cardapio.produto', $produtoRelacionado->slug_produto) }}">{{ $produtoRelacionado->nome_produto }}</a></h4>

                                                @if ($produtoRelacionado->valor_produto > 0)<div class="price">R$ {{ number_format($produtoRelacionado->valor_produto, 2, ',', '.') }}</div>@endif
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div><!-- End Related Products -->
                        </div><!-- Product Detail -->
                    </div><!-- End Shop Single -->
                </div>

                <!--Sidebar Side-->
                <div class="sidebar-side sticky-container col-lg-3 col-md-12 col-sm-12">
                    <aside class="sidebar theiaStickySidebar">
                        <div class="sticky-sidebar">
                            <!-- Search Widget -->
                            <div class="sidebar-widget search-widget">
                                <form method="post" action="contact.html">
                                    <div class="form-group">
                                        <input type="search" name="search-field" value="" placeholder="Pesquisar produtos..." required>
                                        <button type="submit"><span class="icon fa fa-search"></span></button>
                                    </div>
                                </form>
                            </div>


                            <div class="sidebar-widget tags-widget">
                                <h3 class="widget-title">Categorias</h3>
                                <ul class="tag-list clearfix">
                                    @foreach($listaCategoria as $linha)
                                    <li><a href="{{ route('cardapio.categoria', $linha->id_categoria) }}">{{ $linha->nome_categoria }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </aside>
                </div>
            </div>
        </div>
    </div>
    <!--End Sidebar Page Container-->
