@extends('layouts.site')
@section('title', ($application->title ?: $application->name).' | '.($settings['empresa'] ?? 'E&M Metal Industry'))
@section('description', $application->description)
@section('body_app', $application->slug)
@section('body_wa', $application->whatsapp_message ?: 'Hola E&M, busco ruedas para '.$application->name.'.')
@section('content')
<section class="ph"><img class="iso" src="{{ asset('img/marca/isotipo-blanco.svg') }}" alt=""><div class="w"><nav class="crumb" aria-label="Ruta"><a href="{{ route('home') }}">Inicio</a><a href="{{ route('aplicaciones') }}">Aplicaciones</a><span>{{ $application->name }}</span></nav><h1>{{ $application->name }}</h1><p>{{ $application->description }}</p></div></section>
<section class="filters"><div class="w"><div class="frow"></div><div class="more"></div><div class="panel" hidden></div></div></section>
<section class="cat"><div class="w"><div class="bar"><nav class="pages" aria-label="Páginas"></nav><p class="cnt" aria-live="polite"></p><label class="f"><span class="sr">Ordenar</span><select id="orden"><option value="pop">Popularidad</option><option value="asc">Serie, ascendente</option><option value="desc">Serie, descendente</option><option value="d">Menor diámetro</option><option value="kg">Mayor carga</option></select></label></div>
<label class="f" style="margin-bottom:16px"><span class="sr">Buscar por serie, referencia o medida</span><input id="buscar" type="search" placeholder="Buscar por serie, referencia o medida: 551, M12, placa…"></label><div class="chips"></div><div class="grid"></div><nav class="pages" aria-label="Páginas, final" style="margin-top:28px;justify-content:center"></nav></div></section>
@endsection
@push('scripts')
<script src="{{ asset('js/catalogo.js') }}"></script>
@endpush
