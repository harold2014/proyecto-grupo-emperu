@extends('layouts.admin')
@section('title', 'Panel')
@section('content')
<h1>Panel</h1>
<div class="grid">
<div class="stat"><span>Productos</span><b>{{ $products }}</b></div>
<div class="stat"><span>Publicados</span><b>{{ $published }}</b></div>
<div class="stat"><span>Aplicaciones</span><b>{{ $applications }}</b></div>
<div class="stat"><span>Asesores</span><b>{{ $advisors }}</b></div>
</div>
<p style="margin-top:22px"><a class="btn" href="{{ route('admin.products.create') }}">Nuevo producto</a> <a class="btn line" href="{{ route('admin.settings.edit') }}">Editar datos del sitio</a></p>
@endsection
