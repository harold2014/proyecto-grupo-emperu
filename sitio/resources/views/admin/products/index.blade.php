@extends('layouts.admin')
@section('title', 'Productos')
@section('content')
<p style="display:flex;justify-content:space-between;align-items:center"><h1>Productos</h1><a class="btn" href="{{ route('admin.products.create') }}">Nuevo producto</a></p>
<table><thead><tr><th></th><th>Serie</th><th>Referencia</th><th>Medida</th><th>Estado</th><th></th></tr></thead><tbody>
@foreach($products as $product)
<tr>
<td><img class="thumb" src="{{ $product->photo() }}" alt=""></td>
<td>{{ $product->serie }}</td>
<td>{{ $product->ref }}</td>
<td>Ø {{ $product->diameter }} mm · {{ $product->load_kg }} kg</td>
<td>{{ $product->published ? 'Publicado' : 'Oculto' }}{{ $product->featured ? ' · Inicio' : '' }}</td>
<td><a href="{{ route('admin.products.edit', $product) }}">Editar</a>
<form method="post" action="{{ route('admin.products.destroy', $product) }}" style="display:inline" onsubmit="return confirm('¿Eliminar este producto?')">@csrf @method('DELETE')<button class="danger" type="submit">Eliminar</button></form></td>
</tr>
@endforeach
</tbody></table>
@endsection
