@extends('layouts.admin')
@section('title', $product->exists ? 'Editar producto' : 'Nuevo producto')
@section('content')
<h1>{{ $product->exists ? 'Editar producto' : 'Nuevo producto' }}</h1>
<form class="card" method="post" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}" enctype="multipart/form-data">
@csrf
@if($product->exists) @method('PUT') @endif
<div class="row">
<label>Referencia<input name="ref" value="{{ old('ref', $product->ref) }}" required></label>
<label>Serie<input name="serie" value="{{ old('serie', $product->serie) }}" required></label>
<label>Slug<input name="slug" value="{{ old('slug', $product->slug) }}"></label>
<label>Modelo<input name="modelo" value="{{ old('modelo', $product->modelo) }}" required></label>
<label>Freno<input name="freno" value="{{ old('freno', $product->freno) }}" required></label>
<label>Clave de freno<input name="freno_key" value="{{ old('freno_key', $product->freno_key) }}" placeholder="general, rueda, central-rueda…"></label>
<label>Diámetro (mm)<input type="number" name="diameter" value="{{ old('diameter', $product->diameter) }}" required></label>
<label>Carga (kg)<input type="number" name="load_kg" value="{{ old('load_kg', $product->load_kg) }}" required></label>
<label>Altura (mm)<input type="number" name="height" value="{{ old('height', $product->height) }}" required></label>
<label>Ancho (mm)<input type="number" name="width" value="{{ old('width', $product->width) }}"></label>
<label>Fijación<input name="fixing" value="{{ old('fixing', $product->fixing) }}" required></label>
<label>Medida de fijación<input name="fixing_detail" value="{{ old('fixing_detail', $product->fixing_detail) }}" required></label>
<label>Material<input name="material" value="{{ old('material', $product->material) }}" required></label>
<label>Dureza<input name="hardness" value="{{ old('hardness', $product->hardness) }}" required></label>
<label>Carcasa<input name="housing" value="{{ old('housing', $product->housing) }}" required></label>
<label>GTIN / EAN<input name="gtin" value="{{ old('gtin', $product->gtin) }}"></label>
<label>Orden<input type="number" name="sort_order" value="{{ old('sort_order', $product->sort_order ?? 0) }}"></label>
</div>
<label>Descripción<textarea name="description" rows="4" required>{{ old('description', $product->description) }}</textarea></label>
<label>Datos técnicos<textarea name="specs_text" rows="10">{{ old('specs_text', collect($product->specs ?? [])->map(fn ($g) => '# '.$g['title']."\n".collect($g['rows'])->map(fn ($r) => $r['label'].' | '.$r['value'])->implode("\n"))->implode("\n")) }}</textarea></label>
<p class="muted">Usa una línea con # para cada grupo y luego Etiqueta | Valor.</p>
<label>Características<textarea name="features_text" rows="6">{{ old('features_text', implode("\n", $product->features ?? [])) }}</textarea></label>
<p class="muted">Una característica por línea.</p>
<div class="checks">
@foreach($applications as $application)
<label style="font-weight:400"><input type="checkbox" name="applications[]" value="{{ $application->id }}" style="width:auto" @checked(collect(old('applications', $product->applications?->pluck('id')->all() ?? []))->contains($application->id))> {{ $application->name }}</label>
@endforeach
</div>
<div class="checks" style="margin:12px 0">
<label style="font-weight:400"><input type="checkbox" name="conductive" value="1" style="width:auto" @checked(old('conductive', $product->conductive))> Conductora</label>
<label style="font-weight:400"><input type="checkbox" name="featured" value="1" style="width:auto" @checked(old('featured', $product->featured))> Mostrar en inicio</label>
<label style="font-weight:400"><input type="checkbox" name="published" value="1" style="width:auto" @checked(old('published', $product->published ?? true))> Publicado</label>
</div>
<div class="row">
<label>Foto 1<input type="file" name="photo_1" accept="image/*">@if($product->photo())<img class="thumb" src="{{ $product->photo(0) }}" alt="">@endif</label>
<label>Foto 2<input type="file" name="photo_2" accept="image/*">@if(($product->photos[1] ?? null))<img class="thumb" src="{{ $product->photo(1) }}" alt="">@endif</label>
<label>Foto 3<input type="file" name="photo_3" accept="image/*">@if(($product->photos[2] ?? null))<img class="thumb" src="{{ $product->photo(2) }}" alt="">@endif</label>
</div>
<button type="submit">Guardar</button>
</form>
@endsection
