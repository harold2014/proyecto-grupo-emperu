<!DOCTYPE html>
<html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>@yield('title', $settings['empresa'] ?? 'E&M Metal Industry')</title>
<meta name="description" content="@yield('description', $settings['hero_texto'] ?? '')"><link rel="icon" href="{{ asset('img/marca/isotipo.svg') }}">
<link rel="stylesheet" href="{{ asset('css/site.css') }}"></head>
<body class="@yield('body_class')" @hasSection('body_app') data-app="@yield('body_app')" @endif @hasSection('body_wa') data-wa="@yield('body_wa')" @endif>
<header class="top"><div class="w"><a class="logo" href="{{ route('home') }}" aria-label="{{ $settings['empresa'] ?? 'E&M Metal Industry' }}, inicio"><img class="a" src="{{ asset('img/marca/logo.svg') }}" alt="" width="175" height="58"><img class="b" src="{{ asset('img/marca/logo-blanco.svg') }}" alt="" width="175" height="58"></a>
<nav class="nav" aria-label="Principal"><a href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif>Inicio</a><a href="{{ route('catalogo') }}" @if(request()->routeIs('catalogo') || request()->routeIs('producto')) aria-current="page" @endif>Catálogo</a><div><a href="{{ route('aplicaciones') }}" @if(request()->routeIs('aplicaciones') || request()->routeIs('aplicacion')) aria-current="page" @endif>Aplicaciones @include('partials.icon', ['name' => 'down', 'size' => 16])</a><div class="mega"><div class="w">@foreach($navApplications as $application)<a href="{{ $application->url() }}"><img src="{{ $application->imageUrl() }}" alt="" width="900" height="900" loading="lazy">{{ $application->name }}</a>@endforeach</div></div></div><a href="{{ route('nosotros') }}" @if(request()->routeIs('nosotros')) aria-current="page" @endif>Nosotros</a><a href="{{ route('contacto') }}" @if(request()->routeIs('contacto')) aria-current="page" @endif>Contacto</a></nav>
<div class="tools"><a class="tool" href="{{ route('favoritos') }}" aria-label="Favoritos">@include('partials.icon', ['name' => 'heart', 'size' => 24])<span class="badge"></span></a><button class="tool burger" type="button" aria-label="Menú" aria-expanded="false">@include('partials.icon', ['name' => 'menu', 'size' => 26])</button></div>
<button class="btn" type="button" data-wa-open="ventas">Cotizar</button></div></header>
<main>@yield('content')</main>
<footer class="foot"><div class="w"><div class="g"><div><img src="{{ asset('img/marca/logo-blanco.svg') }}" alt="{{ $settings['empresa'] ?? 'E&M Metal Industry' }}" width="190" height="63"><p style="max-width:34ch">Ruedas giratorias y herrajes para equipos que necesitan moverse bien.</p></div>
<div><h3>Aplicaciones</h3><ul>@foreach($navApplications as $application)<li><a href="{{ $application->url() }}">{{ $application->name }}</a></li>@endforeach</ul></div>
<div><h3>Empresa</h3><ul><li><a href="{{ route('catalogo') }}">Catálogo</a></li><li><a href="{{ route('aplicaciones') }}">Aplicaciones</a></li><li><a href="{{ route('nosotros') }}">Nosotros</a></li><li><a href="{{ route('contacto') }}">Contacto</a></li><li><a href="{{ route('favoritos') }}">Favoritos</a></li></ul></div>
<div><h3>Atención</h3><ul><li>{{ $settings['horario_semana'] ?? 'Lunes a viernes, 8:00 a 18:00' }}</li><li>{{ $settings['horario_sabado'] ?? 'Sábados, 9:00 a 13:00' }}</li><li><a href="{{ route('contacto') }}" data-wa-open="">Escribir por WhatsApp</a></li></ul></div></div>
<div class="end"><span>© {{ date('Y') }} {{ $settings['empresa'] ?? 'E&M Metal Industry' }}</span><span>{{ $settings['pie'] ?? '' }}</span></div></div></footer>
<button class="wab" type="button" aria-label="WhatsApp: hablar con un asesor" aria-expanded="false"></button><section class="wap" aria-label="Asesores por WhatsApp"></section><div class="toast" role="status"></div>
<script>window.EM=@json($emConfig);@isset($catalog)window.PRODUCTOS=@json($catalog);@endisset @isset($applicationsMap)window.APLICACIONES=@json($applicationsMap);@endisset</script>
<script src="{{ asset('js/plantillas.js') }}"></script><script src="{{ asset('js/sitio.js') }}"></script>
@stack('scripts')
</body></html>
