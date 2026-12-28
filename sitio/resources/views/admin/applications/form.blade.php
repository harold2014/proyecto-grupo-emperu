@extends('layouts.admin')
@section('title', $application->exists ? 'Editar aplicación' : 'Nueva aplicación')
@section('content')
<h1>{{ $application->exists ? 'Editar aplicación' : 'Nueva aplicación' }}</h1>
<form class="card" method="post" action="{{ $application->exists ? route('admin.applications.update', $application) : route('admin.applications.store') }}" enctype="multipart/form-data">
@csrf
@if($application->exists) @method('PUT') @endif
<div class="row">
<label>Nombre<input name="name" value="{{ old('name', $application->name) }}" required></label>
<label>Slug<input name="slug" value="{{ old('slug', $application->slug) }}"></label>
<label>Título de página<input name="title" value="{{ old('title', $application->title) }}"></label>
<label>Orden<input type="number" name="sort_order" value="{{ old('sort_order', $application->sort_order ?? 0) }}"></label>
</div>
<label>Descripción<textarea name="description" rows="3" required>{{ old('description', $application->description) }}</textarea></label>
<label>Mensaje de WhatsApp<input name="whatsapp_message" value="{{ old('whatsapp_message', $application->whatsapp_message) }}"></label>
<label>Imagen<input type="file" name="image_file" accept="image/*">@if($application->image)<img class="thumb" src="{{ $application->imageUrl() }}" alt="">@endif</label>
<label><input type="checkbox" name="published" value="1" style="width:auto" @checked(old('published', $application->published ?? true))> Publicada</label>
<button type="submit">Guardar</button>
</form>
@endsection
