@extends('layouts.app')
@section('title','Revisar correo')
@section('content')
<div class="nx mailroom"><section class="paper card"><small>Revisión final</small><h1>{{ $e->razon_social }}</h1>
<p>Para {{ $e->correo_verificado }}</p><h2>{{ $data['asunto'] }}</h2>
<div style="white-space:pre-wrap">{{ $data['mensaje'] }}</div>
@foreach($profiles as $p)<div class="event"><i data-lucide="paperclip"></i><a href="{{ route('postulantes.cv.mostrar',$p) }}" target="_blank" rel="noopener">{{ $p->nombre }} {{ $p->apellido }} · PDF ↗</a></div>@endforeach
<form method="post" action="{{ route('envios.send') }}">@csrf<input type="hidden" name="token" value="{{ $token }}">
<label><input required type="checkbox" name="confirmado"> Revisé el destinatario y los CV adjuntos.</label>
@if($smtp)<button class="action" name="modo" value="correo">Enviar correo</button>
@else<p>Envío directo desactivado. En la muestra o sin SMTP podés descargar el borrador y abrirlo en un cliente de correo compatible.</p>@endif
<button class="action secondary" name="modo" value="borrador">Descargar borrador .eml</button></form>
<a class="action secondary" href="{{ route('envios') }}">Volver sin enviar</a></section></div>
@endsection
