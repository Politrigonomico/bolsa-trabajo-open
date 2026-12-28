@extends('layouts.app')
@section('title','Identidad visual')
@section('content')
<div class="nx"><small>Administración</small><h1>Identidad visual</h1>
<p>Personalizá el acceso, el panel y los documentos de tu institución.</p>
<form class="card editor" action="{{ route('marca.update') }}" method="post" enctype="multipart/form-data">@csrf

<label>Logo institucional · PNG o JPG de hasta 2 MB<input id="newlogo" name="logo" type="file" accept="image/png,image/jpeg"></label>
<label>Nombre de la institución<input name="institucion" maxlength="65" required value="{{ old('institucion',config('municipio.institucion')) }}"></label>
<label>Color principal<input type="color" name="color" value="{{ config('municipio.color','#08796e') }}" oninput="document.documentElement.style.setProperty('--ink',this.value)"></label>
<button class="action"><i data-lucide="check"></i>Guardar cambios</button>
</form></div>
@endsection
