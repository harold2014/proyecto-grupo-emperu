@extends('layouts.admin')
@section('title', 'Aplicaciones')
@section('content')
<p style="display:flex;justify-content:space-between;align-items:center"><h1>Aplicaciones</h1><a class="btn" href="{{ route('admin.applications.create') }}">Nueva aplicación</a></p>
<table><thead><tr><th></th><th>Nombre</th><th>Productos</th><th>Estado</th><th></th></tr></thead><tbody>
@foreach($applications as $application)
<tr>
<td><img class="thumb" src="{{ $application->imageUrl() }}" alt=""></td>
<td>{{ $application->name }}</td>
<td>{{ $application->products_count }}</td>
<td>{{ $application->published ? 'Publicada' : 'Oculta' }}</td>
<td><a href="{{ route('admin.applications.edit', $application) }}">Editar</a>
<form method="post" action="{{ route('admin.applications.destroy', $application) }}" style="display:inline" onsubmit="return confirm('¿Eliminar esta aplicación?')">@csrf @method('DELETE')<button class="danger" type="submit">Eliminar</button></form></td>
</tr>
@endforeach
</tbody></table>
@endsection
