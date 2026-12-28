@extends('layouts.app')
@section('title','Equipo')
@section('content')
<div class="nx"><small>Administración</small><h1>Equipo y permisos</h1>
<p>Consulta ve indicadores y vacantes. Operación gestiona perfiles, CV y búsquedas. Administración también puede eliminar, exportar y configurar el sistema.</p>
<div class="jobs">
@foreach($users->prepend(new App\Models\User) as $u)
<details class="card" @if(!$u->exists) open @endif><summary>{{ $u->name ?? '+ Crear cuenta' }} {{ $u->exists ? ' · '.$u->rol.($u->activo?'':' · inactivo') : '' }}</summary>
<form method="post" class="editor" action="{{ route('equipo.save',$u->id) }}">@csrf
<label>Usuario<input name="name" required value="{{ $u->name }}" autocomplete="off"></label>
<label>Correo<input name="email" type="email" required value="{{ $u->email }}"></label>
<label>Permisos<select name="rol" @disabled($u->id===auth()->id())>@foreach(['consulta'=>'Consulta','operador'=>'Operación','admin'=>'Administración'] as $r=>$label)<option @selected($u->rol===$r) value="{{ $r }}">{{ $label }}</option>@endforeach</select></label>
@if($u->id===auth()->id())<input name="rol" type="hidden" value="admin">@endif
<label>Contraseña {{ $u->exists?'(vacía para conservar)':'' }}<input type="password" autocomplete="new-password" minlength="12" name="password" @required(!$u->exists) placeholder="Mínimo 12 caracteres"></label>
<label>Repetir contraseña<input type="password" autocomplete="new-password" name="password_confirmation"></label>
<label><input type="checkbox" name="activo" value="1" @checked(!$u->exists || $u->activo) @disabled($u->id===auth()->id())> Acceso habilitado</label>
<button class="action">Guardar cuenta</button></form></details>
@endforeach</div></div>
@endsection
