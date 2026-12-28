<!DOCTYPE html>
<html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>@yield('title', 'Administración') | E&M Metal Industry</title>
<link rel="icon" href="{{ asset('img/marca/isotipo.svg') }}">
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
<link rel="stylesheet" href="{{ asset('css/site.css') }}" media="print"></head>
<body>
<header class="top"><div class="wrap"><a href="{{ route('admin.dashboard') }}"><b>E&amp;M</b> administración</a>
<nav class="nav"><a href="{{ route('admin.products.index') }}">Productos</a><a href="{{ route('admin.applications.index') }}">Aplicaciones</a><a href="{{ route('admin.advisors.index') }}">Asesores</a><a href="{{ route('admin.settings.edit') }}">Sitio</a><a href="{{ route('home') }}" target="_blank">Ver sitio</a>
<form method="post" action="{{ route('admin.logout') }}">@csrf<button class="line" type="submit">Salir</button></form></nav></div></header>
<main class="wrap">
@if(session('ok'))<p class="ok">{{ session('ok') }}</p>@endif
@if($errors->any())<div class="err">{{ $errors->first() }}</div>@endif
@yield('content')
</main>
</body></html>
