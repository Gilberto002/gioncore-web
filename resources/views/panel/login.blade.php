@extends('panel.layout')
@section('content')
<div class="signin"><div>
@include('panel.brand')
<form class="box" method="post" action="/admin/ingresar">
@csrf
<div class="eyebrow">Administración</div>
<h1>Iniciar sesión</h1>
<p>Accede al panel privado de proyectos.</p>
@if($errors->any())<div class="warn" role="alert">{{ $errors->first() }}</div>@endif
<label>Usuario o correo electrónico<input required type="text" autocapitalize="none" spellcheck="false" name="email" autocomplete="username"></label>
<label>Contraseña<input required type="password" name="password" autocomplete="current-password"></label>
<button class="primary">Entrar al panel →</button>
</form>
</div></div>
@endsection
