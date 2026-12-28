@extends('layouts.app')
@section('title','Búsqueda laboral')
@section('content')
<div class="nx"><small>Vacantes</small><h1>{{ $v->exists?'Editar vacante':'Nueva vacante' }}</h1>
@if($empresas->isEmpty())<p>Primero <a href="{{ route('empresas.create') }}"><u>registrá una empresa</u></a>.</p>
@elseif($rubros->isEmpty())<p>Pedile al administrador que cargue un rubro.</p>
@else
<form class="editor card" method="post" action="{{ route('vacantes.save',$v->id) }}">@csrf
<label>Puesto<input required name="titulo" maxlength="120" value="{{ old('titulo',$v->titulo) }}"></label>
<label>Empresa<select required name="empresa_id">@foreach($empresas as $e)<option value="{{ $e->id }}" @selected(old('empresa_id',$v->empresa_id)==$e->id)>{{ $e->razon_social }}</option>@endforeach</select></label>
<label>Rubro<select required name="rubro_id">@foreach($rubros as $r)<option value="{{ $r->id }}" @selected(old('rubro_id',$v->rubro_id)==$r->id)>{{ $r->rubro }}</option>@endforeach</select></label>
<label>Localidad<input required name="localidad" maxlength="100" value="{{ old('localidad',$v->localidad) }}"></label>
<label>Cupos<input required type="number" min="1" max="1000" name="cupos" value="{{ old('cupos',$v->cupos ?? 1) }}"></label>
<label>Requisitos<textarea name="requisitos" maxlength="2000">{{ old('requisitos',$v->requisitos) }}</textarea></label>
<button class="action">Guardar y abrir tablero</button></form>@endif</div>
@endsection
