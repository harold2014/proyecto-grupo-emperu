@extends('layouts.admin')
@section('title', $advisor->exists ? 'Editar asesor' : 'Nuevo asesor')
@section('content')
<h1>{{ $advisor->exists ? 'Editar asesor' : 'Nuevo asesor' }}</h1>
<form class="card" method="post" action="{{ $advisor->exists ? route('admin.advisors.update', $advisor) : route('admin.advisors.store') }}">
@csrf
@if($advisor->exists) @method('PUT') @endif
<div class="row">
<label>Nombre<input name="name" value="{{ old('name', $advisor->name) }}" required></label>
<label>Identificador<input name="slug" value="{{ old('slug', $advisor->slug) }}"></label>
<label>Área<input name="area" value="{{ old('area', $advisor->area) }}" required></label>
<label>Ayuda<input name="help" value="{{ old('help', $advisor->help) }}" required></label>
<label>WhatsApp<input name="phone" value="{{ old('phone', $advisor->phone) }}" required></label>
<label>Orden<input type="number" name="sort_order" value="{{ old('sort_order', $advisor->sort_order ?? 0) }}"></label>
</div>
<label><input type="checkbox" name="active" value="1" style="width:auto" @checked(old('active', $advisor->active ?? true))> Activo</label>
<button type="submit">Guardar</button>
</form>
@endsection
