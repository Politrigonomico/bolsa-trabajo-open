<!doctype html><html lang="es"><head><title>Ingresar · {{ config('municipio.institucion') }}</title>@include('partials.nexo')</head>
<body class="access">
<section><div class="brand"><i data-lucide="layers-3"></i>{{ config('municipio.institucion') }} <span>Empleo</span></div>
<div><small>Oficina de empleo</small><h1>Talento local.<br><span>Oportunidades</span><br>que conectan.</h1></div>
<svg viewBox="0 0 720 300" preserveAspectRatio="none" aria-hidden="true">
@for($i=0;$i<30;$i++)
<path d="M-20 {{ 70+$i*7 }} C270 {{ 350+$i*3 }} 420 {{ -150+$i*12 }} 760 {{ 90+$i*5 }}" stroke="#60e7cd" stroke-opacity=".5" fill="none"/>
@endfor</svg></section>
<div class="nx"><form class="editor" action="{{ route('login.post') }}" method="post">@csrf
<p>{{ config('municipio.institucion') }}</p>
<h1>Iniciar sesión</h1>
@include('partials.flash-messages')
<label>Usuario<input name="name" value="{{ old('name') }}" required autocomplete="username" autofocus></label>
<label>Contraseña<input name="password" type="password" required autocomplete="current-password"></label>
<button class="action">Ingresar <i data-lucide="arrow-right"></i></button>
<a style="display:block;margin-top:20px" href="{{ route('portal.home') }}">← Volver al portal</a></form></div></body></html>
