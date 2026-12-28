@extends('layouts.app')
@section('title','Envío de CV')
@section('content')
<div class="nx mailroom">
<small>Intermediación laboral</small><h1>Envío de CV</h1>
<p>Verificá el contacto por un canal independiente antes de compartir datos personales.</p>
<div class="jobs">
<section class="card"><h2>1. Empresas y solicitudes</h2>
@forelse($empresas as $e)
<details class="contact"><summary>{{ $e->razon_social }} · {{ $e->correo_verificado && $e->correo_verificado===$e->rrhh?->email?'Verificada':'Por verificar' }}</summary>
<p>{{ $e->portal?'Portal público':'Oficina' }} · CUIT {{ $e->cuit }} · {{ $e->rubro_empresa }}</p>
<p>{{ $e->observacion }}</p><p>{{ $e->rrhh?->contacto }} · {{ $e->rrhh?->telefono }} · {{ $e->rrhh?->email }}</p>
@if($e->rrhh?->email && $e->correo_verificado!==$e->rrhh->email)
<form action="{{ route('envios.verify',$e) }}" method="post">@csrf
<input type="hidden" name="email" value="{{ $e->rrhh->email }}"><label><input type="checkbox" required name="confirmado"> Verifiqué la empresa y este correo.</label>
<button class="action secondary">Confirmar contacto</button></form>
@endif</details>
@empty<p>Todavía no hay empresas registradas.</p>@endforelse
</section>
<section class="card"><h2>2. Preparar correo</h2>
<form id="compose" method="post" action="{{ route('envios.preview') }}">@csrf
<label>Destinatario<select name="empresa" required><option value="">Elegí una empresa verificada</option>
@foreach($empresas as $e)
@if($e->correo_verificado && $e->correo_verificado===$e->rrhh?->email)<option value="{{ $e->id }}" @selected(old('empresa')==$e->id)>{{ $e->razon_social }} · {{ $e->correo_verificado }}</option>@endif
@endforeach</select></label>
<label>Asunto<input name="asunto" maxlength="150" required value="{{ old('asunto','Perfiles recomendados por la Oficina de Empleo') }}"></label>
<label>Mensaje<textarea name="mensaje" rows="5" required maxlength="1800">{{ old('mensaje',"Hola, adjuntamos los currículums seleccionados para su búsqueda. Les pedimos que utilicen estos datos únicamente para este proceso de selección.\n\nOficina de Empleo · ".config('municipio.institucion')) }}</textarea></label>
<button class="action">Revisar selección →</button></form></section></div>
<section class="card"><h2>3. Elegir postulantes</h2><p>Hasta 8 PDF por envío. Podés buscar por apellido, nombre, localidad o rubro antes de elegir.</p>
<div id="chosen"></div><p id="total-cv" aria-live="polite"></p>
<form class="rowx" id="filter-profiles" action="{{ route('envios') }}"><input name="q" placeholder="Buscar perfiles" value="{{ $q }}"><button class="action secondary">Filtrar</button></form>
<div id="profiles">
@foreach($profiles as $p)
<div class="event"><label><input type="checkbox" form="compose" name="ids[]" value="{{ $p->id }}">{{ $p->apellido }}, {{ $p->nombre }}</label>
<p>{{ $p->rubro?->rubro }} · {{ $p->localidad }} {{ $p->portal?'· Portal':'' }}</p>
<a target="_blank" rel="noopener" href="{{ route('postulantes.cv.mostrar',$p) }}">CV ↗</a>
</div>
@endforeach
{{ $profiles->links() }}</div>
<script defer src="{{ asset('envios.js') }}"></script>
<button form="compose" class="action">Revisar selección →</button>
</section>
<section class="card"><h2>Últimos movimientos</h2>
@forelse($history as $h)<div class="event">{{ $h->destino }} · {{ $h->estado }} · {{ count(json_decode($h->perfiles)) }} CV · {{ \Carbon\Carbon::parse($h->created_at)->timezone('America/Argentina/Buenos_Aires')->format('d/m/Y H:i') }}</div>@empty<p>Sin envíos registrados.</p>@endforelse</section>
</div>
@endsection
