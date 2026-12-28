@extends('layouts.portal')
@section('content')
<div class="paper card"><small>Perfil registrado</small><h1>Tu currículum está listo</h1>
<p>Descargalo en este navegador dentro de los próximos 20 minutos. Si usás una computadora compartida, finalizá al terminar.</p>
<a class="action" href="{{ route('portal.pdf') }}">Descargar PDF <i data-lucide="download"></i></a>
<form method="post" action="{{ route('portal.fin') }}">@csrf<button class="action secondary">Finalizar y volver al portal</button></form></div>
@endsection
