<!DOCTYPE html>
<html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Ingresar | Administración E&amp;M</title>
<link rel="stylesheet" href="{{ asset('css/admin.css') }}"></head>
<body>
<form class="login" method="post" action="{{ route('admin.login.store') }}">
@csrf
<h1>Administración</h1>
<p class="muted">Entra para editar productos, aplicaciones y datos del sitio.</p>
@if($errors->any())<p class="err">{{ $errors->first() }}</p>@endif
<label>Correo<input type="email" name="email" value="{{ old('email') }}" required autofocus></label>
<label>Contraseña<input type="password" name="password" required></label>
<label><input type="checkbox" name="remember" value="1" style="width:auto"> Recordarme</label>
<button type="submit">Entrar</button>
</form>
</body></html>
