@if (in_array($produto->cor_produto, ['AZUL', 'VERMELHO', 'VERDE'], true))
<form action="{{ route('pedidos.store') }}" method="POST" class="sara-order-form">
    @csrf
    <input type="hidden" name="id_produto" value="{{ $produto->id_produto }}">
    <button type="submit" class="theme-btn btn-style-two">
        Fazer pedido
    </button>
    @error('id_produto')
        <p class="sara-form-error" role="alert">{{ $message }}</p>
    @enderror
</form>
@else
    <p class="sara-form-error">Indisponível para pedido no momento.</p>
@endif
