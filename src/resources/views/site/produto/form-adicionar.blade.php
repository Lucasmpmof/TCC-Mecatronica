<form action="{{ route('pedidos.store') }}" method="POST" class="sara-order-form">
    @csrf
    <input type="hidden" name="id_produto" value="{{ $produto->id_produto }}">
    <button type="submit" class="theme-btn btn-style-two">
        Adicionar à triagem
    </button>
    @error('id_produto')
        <p class="sara-form-error" role="alert">{{ $message }}</p>
    @enderror
</form>