@extends('layouts.site')
@section('title', 'Aplicaciones | '.($settings['empresa'] ?? 'E&M Metal Industry'))
@section('description', 'El equipo que vas a mover define la rueda. Elige el tuyo y verás solo los modelos que le corresponden.')
@section('content')
<section class="ph"><img class="iso" src="{{ asset('img/marca/isotipo-blanco.svg') }}" alt=""><div class="w"><nav class="crumb" aria-label="Ruta"><a href="{{ route('home') }}">Inicio</a><span>Aplicaciones</span></nav><h1>Aplicaciones</h1><p>El equipo que vas a mover define la rueda. Elige el tuyo y verás solo los modelos que le corresponden.</p></div></section>
<section class="sec"><div class="w apps">@foreach($applications as $application)@include('partials.app-card', ['application' => $application])@endforeach</div></section>
@endsection
