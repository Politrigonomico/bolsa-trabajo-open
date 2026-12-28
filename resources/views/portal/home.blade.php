@extends('layouts.portal')
@section('content')
<section class="welcome">
<small>{{ config('municipio.institucion') }}</small>
<h1>Trabajo y talento<br><span>en {{ config('municipio.institucion') }}.</span></h1>
<p>Un espacio para quienes buscan trabajo y para las empresas que necesitan sumar personas a su equipo.</p>
<svg viewBox="0 0 540 340" aria-hidden="true">
@for($i=0;$i<26;$i++)
<path fill="none" stroke="#78ebd0" stroke-opacity=".55" d="M0 {{ 330+$i*6 }} C210 {{ 330-$i*9 }} 275 {{ -55+$i*13 }} 560 {{ 30+$i*8 }}"/>
@endfor
</svg>
</section>
<div class="paths">
<a class="card" href="{{ route('portal.cv') }}"><i data-lucide="file-user"></i><h2>¿Buscás trabajo?</h2>
<p>Armá tu currículum, descargalo en PDF y registrá tu perfil en la bolsa de trabajo.</p><strong>Crear mi currículum <i data-lucide="arrow-right"></i></strong></a>
<a class="card" href="{{ route('portal.empresa') }}"><i data-lucide="building-2"></i><h2>¿Sos empresa? ¡Anotate!</h2>
<p>Contanos qué perfiles necesitás. La oficina revisará tu solicitud y podrá enviarte CV por correo.</p><strong>Registrar mi empresa <i data-lucide="arrow-right"></i></strong></a>
</div>
@endsection
