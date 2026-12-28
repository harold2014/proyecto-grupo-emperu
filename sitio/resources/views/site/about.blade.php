@extends('layouts.site')
@section('title', 'Nosotros | '.($settings['empresa'] ?? 'E&M Metal Industry'))
@section('description', $settings['nosotros_bajada'] ?? '')
@section('content')
<section class="ph"><img class="iso" src="{{ asset('img/marca/isotipo-blanco.svg') }}" alt=""><div class="w"><nav class="crumb" aria-label="Ruta"><a href="{{ route('home') }}">Inicio</a><span>Nosotros</span></nav><h1>{{ $settings['nosotros_titulo'] ?? '' }}</h1><p>{{ $settings['nosotros_bajada'] ?? '' }}</p></div></section>
<section class="sec"><div class="w two" style="align-items:center"><div class="pic"><img src="{{ asset('img/aplicaciones/app-taller.webp') }}" alt="Carro de taller con ruedas E&amp;M" width="900" height="900"></div><div><h2>Una rueda pequeña decide cómo trabaja un equipo grande</h2><p class="lead">{{ $settings['nosotros_lead'] ?? '' }}</p><p>{{ $settings['nosotros_texto'] ?? '' }}</p>@if(!empty($settings['nosotros_nota']))<p class="note">{{ $settings['nosotros_nota'] }}</p>@endif</div></div></section>
<section class="sec team"><div class="w"><div class="head"><h2>Cómo trabajamos</h2></div><ol class="steps" style="list-style:none;padding:0;margin:0"><li><h3>Nos cuentas el equipo</h3><p>Peso, piso, uso y tipo de fijación.</p></li><li><h3>Elegimos la rueda</h3><p>Diámetro, banda y freno que corresponden.</p></li><li><h3>Cotizas por lista</h3><p>Todos los modelos en un solo pedido.</p></li><li><h3>Te acompañamos</h3><p>Repuestos y consultas de instalación.</p></li></ol></div></section>
<section class="sec"><div class="w"><div class="head"><h2>Habla con el equipo</h2></div><div class="agents" style="background:var(--steel);padding:16px;border-radius:4px"></div></div></section>
@endsection
