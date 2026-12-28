<!doctype html><html lang="es"><head>
<title>@yield('title','Gestión') · {{ config('municipio.institucion') }} · Empleo</title>
@include('partials.nexo')
</head><body>
<button id="veil" aria-label="Cerrar menú" onclick="document.body.classList.remove('open')"></button>
<aside id="rail">
<a class="brand" href="{{ route('index') }}"><i data-lucide="layers-3"></i>{{ config('municipio.institucion') }} <span>Empleo</span></a>
<nav>
<a href="{{ route('portal.home') }}"><i data-lucide="globe"></i>Portal público ↗</a>
@foreach(['Espacio de trabajo'=>[['index','layout-dashboard','Inicio'],['vacantes.index','briefcase','Vacantes'],['busqueda','users','Postulantes'],['buscar_empresa','building-2','Empresas'],['envios','send','Envío de CV'],['actividades.index','calendar-days','Agenda'],['informes.index','chart-no-axes-combined','Informes']],'Altas'=>[['postulantes.create','user-round-plus','Nuevo postulante'],['empresas.create','briefcase-business','Nueva empresa']],'Administración'=>[['equipo','shield','Equipo'],['auditoria','history','Auditoría'],['marca','palette','Identidad visual'],['configuracion.index','settings-2','Configuración']]] as $group=>$items)
@continue($group=='Administración' && auth()->user()->rol!='admin')
@continue($group=='Altas' && auth()->user()->rol=='consulta')
<small>{{ $group }}</small>
@foreach($items as [$route,$icon,$text])
@continue(auth()->user()->rol=='consulta' && !in_array($route,['index','vacantes.index']))
<a href="{{ route($route) }}" class="{{ request()->routeIs($route==='vacantes.index'?'vacantes.*':$route) ? 'active':'' }}"><i data-lucide="{{ $icon }}"></i>{{ $text }}</a>
@endforeach
@endforeach
</nav>
<div class="account"><b>{{ mb_strtoupper(mb_substr(auth()->user()->name,0,1)) }}</b><div>{{ auth()->user()->name }}<small>Oficina de empleo</small></div>
<form action="{{ route('logout') }}" method="post">@csrf<button title="Cerrar sesión"><i data-lucide="log-out"></i></button></form></div>
</aside>
<div id="workspace">
<header id="bar">
<button class="hamb" aria-label="Menú" onclick="document.body.classList.toggle('open')"><i data-lucide="menu"></i></button>

<strong>{{ config('municipio.institucion') }}</strong>
@if(auth()->user()->rol!='consulta')
<form action="{{ route('buscar') }}"><i data-lucide="search"></i><input aria-label="Buscar" type="search" name="q" required placeholder="Buscar postulantes…"><kbd>Ctrl K</kbd></form>
@endif
<button id="theme" aria-label="Cambiar tema" title="Cambiar tema"><i data-lucide="moon"></i></button>
</header>
<main id="content">
@if(app()->environment('local'))
<div class="notice"><i data-lucide="presentation"></i>Prueba local · Usá únicamente datos ficticios.</div>
@endif
@include('partials.flash-messages')
@yield('content')
</main></div></body></html>
