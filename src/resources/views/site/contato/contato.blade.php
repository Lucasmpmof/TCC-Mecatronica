@extends('layout.site')

@section('content')
    @include('site.contato.titulo-contato')
    @include('site.contato.contate-nos')
    @include('site.contato.mapa')
@endsection

@push('plugins')
<script src="{{ asset('davilla/js/select2.min.js') }}"></script>
@endpush