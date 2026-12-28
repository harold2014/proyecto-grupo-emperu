<article class="card" data-ref="{{ $product->ref }}">
<a class="card-top" href="{{ $product->url() }}"><h3 class="serie">Serie<b>{{ $product->serie }}</b></h3><p class="sub">{{ str_replace([' doble', ' simple'], '', $product->modelo) }}, Ø {{ $product->diameter }} mm, N.º ref. {{ $product->ref }}</p>
<span class="foto"><img src="{{ $product->photo() }}" alt="Serie {{ $product->serie }}, {{ mb_strtolower($product->modelo) }} de {{ $product->diameter }} mm" width="720" height="720" loading="lazy"><i>Imagen referencial</i></span></a>
<p class="desc">{{ $product->cardDescription() }}</p>
<ul class="mini"><li title="Altura de construcción (mm)">@include('partials.icon', ['name' => 'alt'])<span>{{ $product->height }}</span></li><li title="Diámetro de rueda (mm)">@include('partials.icon', ['name' => 'dia'])<span>{{ $product->diameter }}</span></li><li title="Capacidad de carga (kg)">@include('partials.icon', ['name' => 'kg'])<span>{{ $product->load_kg }}</span></li></ul>
<button class="fav" type="button" data-fav="{{ $product->ref }}" aria-pressed="false">@include('partials.icon', ['name' => 'heart', 'size' => 20])<span>Añadir a favoritos</span></button>
<a class="mas" href="{{ $product->url() }}">@include('partials.icon', ['name' => 'arrow', 'size' => 20])<span>Más detalles</span></a></article>
