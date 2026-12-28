@extends('layouts.site')
@section('title', 'Serie '.$product->serie.', Ø '.$product->diameter.' mm, ref. '.$product->ref.' | '.($settings['empresa'] ?? 'E&M Metal Industry'))
@section('description', $product->description)
@section('body_wa', 'Hola E&M, tengo una consulta sobre la Serie '.$product->serie.', ref. '.$product->ref.'.')
@section('content')
<div class="w"><nav class="crumb" aria-label="Ruta" style="margin:22px 0 0"><a href="{{ route('home') }}">Inicio</a><a href="{{ route('catalogo') }}">Catálogo</a><span>Serie {{ $product->serie }}, {{ $product->ref }}</span></nav>
<div class="prod"><div><div class="view"><button class="zoom" type="button" id="abrir-foto" aria-label="Ampliar foto"><img id="foto" src="{{ $product->photo() }}" alt="Serie {{ $product->serie }}, {{ mb_strtolower($product->modelo) }} de {{ $product->diameter }} mm" width="720" height="720"></button></div>
<div class="th">@foreach(($product->photos ?: []) as $i => $photo)<button type="button" data-src="{{ asset($photo) }}" aria-pressed="{{ $i === 0 ? 'true' : 'false' }}" aria-label="Foto {{ $i + 1 }}"><img src="{{ asset($photo) }}" alt="" width="84" height="84" loading="lazy"></button>@endforeach</div></div>
<div class="info"><h1 class="serie">Serie<b>{{ $product->serie }}</b></h1><p class="t2" id="medida">{{ $product->modelo }}, Ø <span data-len="{{ $product->diameter }}">{{ $product->diameter }}</span> <span data-unit>mm</span></p><div class="tags">@foreach($product->applications as $application)<a href="{{ $application->url() }}">{{ $application->name }}</a>@endforeach</div>
<dl><div><dt>N.º ref.:</dt><dd>{{ $product->ref }}</dd></div>@if($product->gtin)<div><dt>GTIN / EAN:</dt><dd>{{ $product->gtin }}</dd></div>@endif</dl><p>{{ $product->description }}</p>
<div class="units" role="group" aria-label="Unidad de medida"><button type="button" data-unit-set="mm" aria-pressed="true">mm</button><button type="button" data-unit-set="in" aria-pressed="false">pulgadas</button></div>
<ul class="big"><li><button type="button" data-pick="D" aria-expanded="false" aria-controls="opciones"><b><span data-len="{{ $product->diameter }}">{{ $product->diameter }}</span><small data-unit>mm</small></b><span>Diámetro</span></button></li><li><button type="button" data-pick="kg" aria-expanded="false" aria-controls="opciones"><b>{{ $product->load_kg }}<small>kg</small></b><span>Carga por rueda</span></button></li><li><button type="button" data-pick="H" aria-expanded="false" aria-controls="opciones"><b><span data-len="{{ $product->height }}">{{ $product->height }}</span><small data-unit>mm</small></b><span>Altura</span></button></li></ul>
<div class="opts" id="opciones" hidden></div>
<div class="buy"><div class="qty"><button type="button" id="menos" aria-label="Menos">−</button><input id="cant" inputmode="numeric" value="4" aria-label="Cantidad"><button type="button" id="mas" aria-label="Más">+</button></div><button class="btn wa" type="button" id="cotizar">@include('partials.icon', ['name' => 'wa'])Cotizar por WhatsApp</button><button class="btn line" type="button" data-fav="{{ $product->ref }}" aria-pressed="false">@include('partials.icon', ['name' => 'heart', 'size' => 20])<span>Añadir a favoritos</span></button></div></div></div>
<div class="tabs" role="tablist"><button type="button" role="tab" aria-selected="true" aria-controls="t1">Datos técnicos</button><button type="button" role="tab" aria-selected="false" aria-controls="t2">Características técnicas</button></div>
<div id="t1" role="tabpanel"><table class="spec">@foreach(($product->specs ?: []) as $group)<tr><th colspan="2">{{ $group['title'] }}</th></tr>@foreach($group['rows'] as $row)<tr><td>{{ $row['label'] }}</td><td>{{ $row['value'] }}</td></tr>@endforeach @endforeach</table></div>
<div id="t2" role="tabpanel" hidden><ul class="feat">@foreach(($product->features ?: []) as $feature)<li>@include('partials.icon', ['name' => 'check'])<span>{{ $feature }}</span></li>@endforeach</ul></div></div>
<div style="height:90px"></div>
@if($related->isNotEmpty())
<section class="favs sec"><div class="w"><div class="head"><div><h2>También te puede servir</h2></div><div class="nav2"><button class="sq" type="button" data-l aria-label="Anteriores">@include('partials.icon', ['name' => 'left'])</button><button class="sq" type="button" data-r aria-label="Siguientes">@include('partials.icon', ['name' => 'arrow'])</button></div></div><div class="rail" aria-label="También te puede servir">@foreach($related as $item)@include('partials.card', ['product' => $item])@endforeach</div><div class="meter"><i></i></div></div></section>
@endif
<script type="application/json" id="dato">@json($product->catalogPayload())</script>
<script type="application/json" id="variantes">@json($variants)</script>
<dialog class="lbox" id="lbox" aria-label="Fotos del producto">
<button class="lbox-x" type="button" data-lbox-close aria-label="Cerrar">×</button>
<button class="lbox-nav prev" type="button" data-lbox-prev aria-label="Foto anterior">‹</button>
<img id="lbox-img" alt="">
<button class="lbox-nav next" type="button" data-lbox-next aria-label="Foto siguiente">›</button>
<p class="lbox-count" id="lbox-count"></p>
</dialog>
@endsection
@push('scripts')
<script src="{{ asset('js/producto.js') }}"></script>
@endpush
