@extends('layouts.portal')
@section('title','Registrar empresa')
@section('content')
<form class="paper card" method="post" action="{{ route('portal.empresa.store') }}">@csrf
<small><a href="{{ route('portal.home') }}">← Portal de empleo</a></small>
<h1>¿Sos empresa? ¡Anotate!</h1><p>Dejanos los datos de la persona que recibirá las recomendaciones.</p>
<div class="fields">
@foreach(['razon_social'=>'Razón social','cuit'=>'CUIT · 11 dígitos','rubro_empresa'=>'Actividad principal','contacto'=>'Nombre del contacto','email'=>'Correo para recibir CV','telefono'=>'Teléfono'] as $field=>$label)
<label>{{ $label }}<input type="{{ $field==='email'?'email':'text' }}" name="{{ $field }}" required value="{{ old($field) }}"></label>
@endforeach
</div>
<label>¿Qué puestos necesitás cubrir? (opcional)<textarea name="observacion" rows="4" maxlength="500" placeholder="Puesto, zona, jornada y experiencia requerida">{{ old('observacion') }}</textarea></label>
<label><input type="checkbox" required name="acepto"> Autorizo a la oficina a registrar estos datos y contactarme por búsquedas laborales.</label>
<button class="action">Enviar solicitud <i data-lucide="arrow-right"></i></button></form>
@endsection
