@extends('layout.site')

@section('content')

@include('site.produto.titulo-produto')
@include('site.produto.sidebar-page-container')

@endsection

@push('plugins')
<script src="{{ asset('davilla/js/sticky_sidebar.min.js') }}"></script>
@endpush