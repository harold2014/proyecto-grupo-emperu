@extends('layouts.admin')
@section('title', 'Asesores')
@section('content')
<p style="display:flex;justify-content:space-between;align-items:center"><h1>Asesores</h1><a class="btn" href="{{ route('admin.advisors.create') }}">Nuevo asesor</a></p>
<table><thead><tr><th>Área</th><th>Nombre</th><th>Teléfono</th><th>Estado</th><th></th></tr></thead><tbody>
@foreach($advisors as $advisor)
<tr>
<td>{{ $advisor->area }}</td>
<td>{{ $advisor->name }}</td>
<td>{{ $advisor->phone }}</td>
<td>{{ $advisor->active ? 'Activo' : 'Oculto' }}</td>
<td><a href="{{ route('admin.advisors.edit', $advisor) }}">Editar</a>
<form method="post" action="{{ route('admin.advisors.destroy', $advisor) }}" style="display:inline" onsubmit="return confirm('¿Eliminar este asesor?')">@csrf @method('DELETE')<button class="danger" type="submit">Eliminar</button></form></td>
</tr>
@endforeach
</tbody></table>
@endsection
