@extends('layouts.admin')
@section('title', 'Datos del sitio')
@section('content')
<h1>Datos del sitio</h1>
<form class="card" method="post" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
@csrf @method('PUT')
<div class="row">
<label>Empresa<input name="empresa" value="{{ old('empresa', $settings['empresa'] ?? '') }}" required></label>
<label>Correo<input type="email" name="correo" value="{{ old('correo', $settings['correo'] ?? '') }}" required></label>
<label>Dirección<input name="direccion" value="{{ old('direccion', $settings['direccion'] ?? '') }}" required></label>
<label>Horario de semana<input name="horario_semana" value="{{ old('horario_semana', $settings['horario_semana'] ?? '') }}" required></label>
<label>Horario de sábado<input name="horario_sabado" value="{{ old('horario_sabado', $settings['horario_sabado'] ?? '') }}" required></label>
<label>Nota del pie<input name="pie" value="{{ old('pie', $settings['pie'] ?? '') }}"></label>
</div>
<h2>Inicio</h2>
<div class="row">
<label>Línea 1<input name="hero_linea_1" value="{{ old('hero_linea_1', $settings['hero_linea_1'] ?? '') }}" required></label>
<label>Línea 2<input name="hero_linea_2" value="{{ old('hero_linea_2', $settings['hero_linea_2'] ?? '') }}" required></label>
<label>Línea 3<input name="hero_linea_3" value="{{ old('hero_linea_3', $settings['hero_linea_3'] ?? '') }}" required></label>
</div>
<label>Texto del hero<textarea name="hero_texto" rows="3" required>{{ old('hero_texto', $settings['hero_texto'] ?? '') }}</textarea></label>
<label>Imagen del hero<input type="file" name="hero_imagen" accept="image/*">@if(!empty($settings['hero_imagen']))<img class="thumb" src="{{ asset($settings['hero_imagen']) }}" alt="">@endif</label>
<p class="muted">Desmarca título, descripción y botones para ver solo la imagen de fondo.</p>
<div class="checks">
<label style="font-weight:400"><input type="checkbox" name="hero_mostrar_titulo" value="1" style="width:auto" @checked(old('hero_mostrar_titulo', \App\Models\Setting::enabled('hero_mostrar_titulo')))> Mostrar título</label>
<label style="font-weight:400"><input type="checkbox" name="hero_mostrar_texto" value="1" style="width:auto" @checked(old('hero_mostrar_texto', \App\Models\Setting::enabled('hero_mostrar_texto')))> Mostrar descripción</label>
<label style="font-weight:400"><input type="checkbox" name="hero_mostrar_botones" value="1" style="width:auto" @checked(old('hero_mostrar_botones', \App\Models\Setting::enabled('hero_mostrar_botones')))> Mostrar botones</label>
</div>
<h2>Nosotros</h2>
<label>Título<input name="nosotros_titulo" value="{{ old('nosotros_titulo', $settings['nosotros_titulo'] ?? '') }}" required></label>
<label>Bajada<textarea name="nosotros_bajada" rows="2" required>{{ old('nosotros_bajada', $settings['nosotros_bajada'] ?? '') }}</textarea></label>
<label>Texto principal<textarea name="nosotros_lead" rows="3" required>{{ old('nosotros_lead', $settings['nosotros_lead'] ?? '') }}</textarea></label>
<label>Texto secundario<textarea name="nosotros_texto" rows="3" required>{{ old('nosotros_texto', $settings['nosotros_texto'] ?? '') }}</textarea></label>
<label>Nota<textarea name="nosotros_nota" rows="2">{{ old('nosotros_nota', $settings['nosotros_nota'] ?? '') }}</textarea></label>
<button type="submit">Guardar</button>
</form>
@endsection
