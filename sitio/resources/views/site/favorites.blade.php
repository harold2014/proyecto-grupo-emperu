@extends('layouts.site')
@section('title', 'Favoritos | '.($settings['empresa'] ?? 'E&M Metal Industry'))
@section('description', 'Ajusta las cantidades y pide una sola cotización por toda la lista.')
@section('content')
<section class="ph"><img class="iso" src="{{ asset('img/marca/isotipo-blanco.svg') }}" alt=""><div class="w"><nav class="crumb" aria-label="Ruta"><a href="{{ route('home') }}">Inicio</a><span>Favoritos</span></nav><h1>Tus favoritos</h1><p>Ajusta las cantidades y pide una sola cotización por toda la lista.</p></div></section>
<section class="sec"><div class="w" id="lista" style="max-width:1080px"></div></section>
@endsection
@push('scripts')
<script src="{{ asset('js/favoritos.js') }}"></script>
@endpush
