<!doctype html><html lang="es"><head>
<title>@yield('title','Empleo') · {{ config('municipio.institucion') }}</title>
@include('partials.nexo')</head><body class="publico">
<header><a href="{{ route('portal.home') }}">@if(\Illuminate\Support\Facades\Storage::disk('private')->exists('marca/logo.png'))<img src="{{ route('portal.logo') }}" alt="">@else<i data-lucide="building-2"></i>@endif<span>Oficina de Empleo</span></a>
<a href="{{ route('portal.home') }}">Inicio</a></header>
<main class="nx">
@if(app()->environment('local'))<div class="notice">Prueba local · Usá solo datos ficticios.</div>@endif
@include('partials.flash-messages')
@yield('content')
</main>
<footer>Empleo · {{ config('municipio.institucion') }}</footer></body></html>
