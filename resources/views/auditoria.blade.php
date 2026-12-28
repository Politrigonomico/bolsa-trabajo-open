@extends('layouts.app')
@section('title','Auditoría')
@section('content')
<div class="nx"><small>Administración</small><h1>Auditoría</h1><p>Operaciones y accesos a documentos · Hora argentina</p>
<div class="card editor" style="max-width:none">
@forelse($events as $event)<div class="event"><div>{{ $event->accion }} · {{ $event->referencia }}<p>{{ $event->name }} · {{ \Carbon\Carbon::parse($event->fecha)->timezone('America/Argentina/Buenos_Aires')->format('d/m/Y H:i:s') }}</p></div></div>
@empty<p>Sin operaciones registradas.</p>@endforelse{{ $events->links() }}</div></div>
@endsection
