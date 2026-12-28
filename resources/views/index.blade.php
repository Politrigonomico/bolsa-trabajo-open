@extends('layouts.app')
@section('title','Inicio')
@section('content')
<div class="nx">
<div class="rowx heading"><div><small>{{ $today->locale('es')->isoFormat('dddd D [de] MMMM · YYYY') }}</small>
<h1>Panel de gestión</h1></div>
<div class="rowx actions">
@unless($consulta)<a class="action" href="{{ route('postulantes.create') }}"><i data-lucide="plus"></i>Nuevo postulante</a>@endunless</div></div>

<div class="metrics">
@foreach([['users','Postulantes','busqueda','#08796e'],['building-2','Empresas','buscar_empresa','#5263d4'],['calendar-clock','Pendientes','actividades.index','#bf6814'],['user-round-plus','Altas del mes','informes.index','#934ebb']] as $i=>[$icon,$label,$url,$color])
<a class="card metric" @unless($consulta) href="{{ route($url) }}" @endunless style="--tone:{{ $color }}"><div class="rowx"><b><i data-lucide="{{ $icon }}"></i></b><i data-lucide="arrow-up-right"></i></div>
<strong>{{ number_format($counts[$i],0,',','.') }}</strong>{{ $label }}</a>
@endforeach
</div>
<section class="card impact"><div><small>Inserción laboral</small><a href="{{ route('vacantes.index') }}">Ver vacantes →</a></div>
@foreach(['Búsquedas abiertas','Derivaciones únicas','Contratos vigentes en tablero','Personas contratadas'] as $i=>$title)
<div><strong>{{ $impacto[$i] }}</strong><p>{{ $title }}</p></div>
@endforeach</section>
<div class="panels" @if($consulta) style="grid-template-columns:1fr" @endif>
<section class="card">
<div class="rowx"><h2>Altas de postulantes</h2><div class="period">@foreach([6,12] as $n)<a class="{{ $months==$n?'chosen':'' }}" href="{{ route('index',['meses'=>$n]) }}">{{ $n }} meses</a>@endforeach</div></div>
<p>{{ array_sum($series) }} registros en el período</p>
@php
$max=max(4,ceil(max($series)/4)*4);
$path='';$step=600/($months-1);
foreach($series as $i=>$v){
$x=$step*$i;$y=160-160*$v/$max;
$path.=$i ? ' C'.($x-$step/2)." $prev ".($x-$step/2)." $y $x $y" : "M0 $y";
$prev=$y;
}
@endphp
<div class="chart">
@for($i=0;$i<=4;$i++)<div class="gridline" style="top:{{ $i*25 }}%"><span>{{ $max*(4-$i)/4 }}</span></div>@endfor
<svg aria-hidden="true" viewBox="0 0 600 160" preserveAspectRatio="none"><defs><linearGradient id="fade" x2="0" y2="1"><stop stop-color="var(--ink)" stop-opacity=".28"/><stop offset="1" stop-color="var(--ink)" stop-opacity=".015"/></linearGradient></defs>
<path d="{{ $path }} L600 160 H0 Z" fill="url(#fade)"/><path d="{{ $path }}" stroke="var(--ink)" stroke-width="3" vector-effect="non-scaling-stroke" fill="none"/></svg>
@foreach($labels as $i=>$date)
<div class="point" style="left:{{ 100*$i/($months-1) }}%"><span>{{ ucfirst($date->locale('es')->isoFormat('MMM')) }}</span><button aria-label="{{ $date->format('m/Y') }} · {{ $series[$i] }}" style="bottom:{{ 100*$series[$i]/$max }}%"><em>{{ $series[$i] }}</em></button></div>
@endforeach
@if(!array_sum($series))<div class="emptychart">Todavía no hay altas en este período</div>@endif
</div>
</section>
@unless($consulta)
<section class="card"><div class="rowx"><h2>Agenda</h2><a href="{{ route('actividades.index') }}">Ver agenda ↗</a></div>
@forelse($tasks as $task)
<div class="event">
<b>{{ $task->fecha?->format('d') }}<small>{{ $task->fecha?->locale('es')->isoFormat('MMM') }}</small></b>
<div>{{ $task->titulo }}<p>{{ $task->categoria }}</p></div>
<form action="{{ route('actividades.completar',$task) }}" method="post">@csrf @method('PATCH')<button title="Marcar como completada"><i data-lucide="circle-check"></i></button></form>
</div>
@empty<div class="blank"><i data-lucide="calendar-check"></i>Sin tareas pendientes</div>@endforelse
</section>@endunless</div>
@unless($consulta)<section class="card latest"><div class="rowx"><h2>Últimos postulantes</h2><a href="{{ route('busqueda') }}">Ver postulantes ↗</a></div>
@forelse($recent as $person)
<div class="event"><b>{{ mb_strtoupper(mb_substr($person->nombre,0,1)) }}</b>{{ $person->nombre }} {{ $person->apellido }}<p>{{ $person->created_at?->timezone('America/Argentina/Buenos_Aires')->format('d/m/Y') }}</p></div>
@empty<p>Los nuevos perfiles aparecerán acá cuando registres el primero.</p>@endforelse</section>
@endunless
</div>
@endsection

