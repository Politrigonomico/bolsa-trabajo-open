@extends('layouts.portal')
@section('title','Crear mi currículum')
@section('content')
@include('partials.camara')
@include('partials.localidades')
<form class="paper card" method="post" action="{{ route('portal.store') }}" enctype="multipart/form-data">@csrf
<small><a href="{{ route('portal.home') }}">← Portal de empleo</a></small>
<h1>Creá tu currículum</h1><p>Completá tus datos para registrarte en la oficina y descargar tu CV en PDF.</p>
<h2>01 &nbsp; Datos de contacto</h2>
<div class="fields">
@foreach(['nombre'=>'Nombre','apellido'=>'Apellido','email'=>'Correo electrónico','telefono'=>'Teléfono','localidad'=>'Localidad'] as $key=>$label)
<label>{{ $label }}<input type="{{ $key==='email'?'email':'text' }}" name="{{ $key }}" required value="{{ old($key) }}" @if($key==='localidad') list="catalogo-localidades" @endif></label>
@endforeach
<label>Área de trabajo<select name="rubro_id" required><option value="">Elegí tu rubro</option>@foreach($rubros as $r)<option value="{{ $r->id }}" @selected(old('rubro_id')==$r->id)>{{ $r->rubro }}</option>@endforeach</select></label></div>
<p>Foto opcional · JPG o PNG de hasta 2 MB</p>
<div class="foto-actions"><input type="file" name="foto" accept="image/jpeg,image/png" aria-label="Foto" onchange="const img=document.getElementById('selfie');img.hidden=!this.files.length;if(this.files.length)img.src=URL.createObjectURL(this.files[0])"><button type="button" data-camera><i data-lucide="camera"></i>Sacar foto</button><img id="selfie" hidden width="64" alt="Vista previa"></div>
<h2>02 &nbsp; Experiencia y formación</h2>
<label>Experiencia laboral (opcional)<textarea name="experiencia_laboral" maxlength="700" rows="5" placeholder="Empezá por tu último puesto. Incluí empresa, período, tareas y logros.">{{ old('experiencia_laboral') }}</textarea></label>
<label>Último nivel completo (opcional)<select name="nivel"><option value="">Sin especificar</option>@foreach(['primaria','secundaria','terciario','universidad'] as $n)<option value="{{ $n }}" @selected(old('nivel')===$n)>{{ ucfirst($n) }}</option>@endforeach</select></label>
<label>Estudios y cursos (opcional)<textarea name="estudios_cursados" rows="4" maxlength="600" placeholder="Título, institución y año. Indicá también si estás cursando.">{{ old('estudios_cursados') }}</textarea></label>
<details><summary>Licencias de conducir (opcional)</summary><div class="fields">@foreach($carnets as $c)<label><input type="checkbox" name="carnets[]" value="{{ $c->id }}" @checked(in_array($c->id,(array)old('carnets',[])))> {{ $c->carnetTipo }} · {{ $c->descripcion }}</label>@endforeach</div></details>
<label><input type="checkbox" name="movilidad_propia" value="1" @checked(old('movilidad_propia'))> Tengo movilidad propia</label>
<h2>03 &nbsp; Uso de tus datos</h2><p>Para inscribirte en el programa y generar el CV, tenés que aceptar ambas condiciones.</p>
<label><input type="checkbox" name="acepto" required> Acepto que {{ config('municipio.institucion') }} guarde mi perfil y mi CV para contactarme por oportunidades laborales.</label>
<label><input type="checkbox" required name="compartir" value="1" @checked(old('compartir'))> También autorizo a la oficina a enviar mi CV con mis datos de contacto a empresas verificadas para búsquedas laborales.</label>
<p>Para modificar tus datos o retirar la autorización, comunicate con la Oficina de Empleo.</p>
<button class="action">Guardar y generar mi CV <i data-lucide="file-check"></i></button>
</form>
@endsection
