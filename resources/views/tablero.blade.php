@extends('layouts.app')
@section('title',$v->titulo)
@section('content')
<div class="nx">
<div class="rowx heading"><div><small><a href="{{ route('vacantes.index') }}">← Vacantes</a> · {{ $v->cerrada?'Cerrada':'Abierta' }}</small>
<h1>{{ $v->titulo }}</h1><p>{{ $v->empresa->razon_social }} · {{ $v->localidad }} · {{ $v->rubro->rubro }} · {{ $v->candidaturas->where('estado','contratado')->count() }} de {{ $v->cupos }} cubiertos</p>
<p>{{ $v->requisitos }}</p></div>
<div class="rowx">@unless($v->cerrada)<a class="action secondary" href="{{ route('vacantes.edit',$v) }}">Editar</a>@endunless
<form method="post" action="{{ route('vacantes.status',$v) }}">@csrf<input type="hidden" name="cerrada" value="{{ (int)!$v->cerrada }}"><button class="action">{{ $v->cerrada?'Reabrir':'Cerrar búsqueda' }}</button></form></div></div>
<p>Arrastrá las tarjetas o elegí una etapa. «CV derivado» registra un envío realizado por la oficina.</p>
<div class="board">
@foreach($etapas as $key=>$label)
<div class="lane" data-state="{{ $key }}">
<div class="rowx"><strong>{{ $label }}</strong><b>{{ $v->candidaturas->where('estado',$key)->count() }}</b></div>
@foreach($v->candidaturas->where('estado',$key) as $c)
<article class="card" draggable="{{ $v->cerrada?'false':'true' }}" id="profile-{{ $c->id }}">
<strong class="grip">@unless($v->cerrada)<i data-lucide="grip-vertical"></i>@endunless {{ $c->postulante->nombre }} {{ $c->postulante->apellido }}</strong>
<p>{{ $c->postulante->localidad }} · <a target="_blank" rel="noopener" href="{{ route('postulantes.cv.mostrar',$c->postulante_id) }}">Ver CV ↗</a></p>
@unless($v->cerrada)
<details><summary>Cambiar etapa</summary><form method="post" action="{{ route('vacantes.move',$v) }}">@csrf
<input type="hidden" name="postulante_id" value="{{ $c->postulante_id }}"><input type="hidden" name="anterior" value="{{ $key }}">
<select aria-label="Etapa" name="estado">@foreach($etapas as $k=>$text)<option value="{{ $k }}" @selected($k===$key)>{{ $text }}</option>@endforeach</select>
<input name="nota" maxlength="500" placeholder="Nota opcional"><button class="action secondary">Mover</button>
</form></details>@endunless</article>
@endforeach</div>
@endforeach
</div>
<div class="jobs">
@unless($v->cerrada)
<section class="card"><h2>{{ $q!==''?'Resultados por nombre':'Coincidencias de rubro' }}</h2><p>Incluye rubros adicionales. Revisá los requisitos antes de seleccionar.</p>
<form class="rowx"><input name="q" placeholder="Buscar cualquier perfil" value="{{ $q }}"><button class="action">Buscar</button></form>
@if($q!=='')<a href="{{ route('vacantes.show',$v) }}">Volver a coincidencias</a>@endif
@forelse($matches as $p)
<div class="event"><div>{{ $p->nombre }} {{ $p->apellido }} · <a href="{{ route('postulantes.cv.mostrar',$p) }}" target="_blank" rel="noopener">CV ↗</a>
<p>{{ $p->todasLasProfesiones()->join(', ') }} · {{ $p->localidad }}</p></div>
<form method="post" action="{{ route('vacantes.move',$v) }}">@csrf
<input type="hidden" name="anterior" value="nuevo"><input type="hidden" name="estado" value="seleccion"><input type="hidden" name="postulante_id" value="{{ $p->id }}"><button class="action secondary">Agregar</button></form></div>
@empty<p>Sin perfiles disponibles.</p>@endforelse
{{ $matches->links() }}</section>@endunless
<section class="card"><h2>Historial de derivaciones y cambios</h2>
@forelse($history as $h)<div class="event"><div><small>{{ $etapas[$h->estado] }}</small>{{ $h->nombre }} {{ $h->apellido }}<p>{{ $h->nota }}</p><p>{{ $h->name }} · {{ \Carbon\Carbon::parse($h->created_at)->timezone('America/Argentina/Buenos_Aires')->format('d/m/Y H:i') }}</p></div></div>
@empty<p>Los movimientos aparecerán acá.</p>@endforelse{{ $history->links() }}</section></div></div>
@endsection


