@extends('layouts.app')
@section('title','Vacantes')
@section('content')
<div class="nx">
<div class="rowx heading"><div><small>Intermediación laboral</small><h1>Vacantes</h1></div>
@if(auth()->user()->rol!='consulta')<a class="action" href="{{ route('vacantes.create') }}"><i data-lucide="plus"></i>Nueva vacante</a>@endif</div>
<div class="jobs">
@forelse($vacantes as $v)
<section class="card">
<div class="rowx"><small>{{ $v->cerrada?'Cerrada':($v->cupos==$v->cubiertos?'Completa':'Abierta') }}</small><b>{{ $v->cubiertos }} / {{ $v->cupos }} cubiertos</b></div>
<h2>{{ $v->titulo }}</h2><p>{{ $v->empresa->razon_social }} · {{ $v->localidad }}</p>
<progress max="{{ $v->cupos }}" value="{{ $v->cubiertos }}"></progress>
<div class="rowx">{{ $v->candidaturas_count }} perfiles
@if(auth()->user()->rol!='consulta')<a href="{{ route('vacantes.show',$v) }}">Abrir tablero →</a>@endif</div>
</section>
@empty<section class="card"><h2>Sin vacantes registradas</h2><p>Para iniciar una búsqueda necesitás una empresa y un rubro.</p></section>
@endforelse
</div>{{ $vacantes->links() }}</div>
@endsection
