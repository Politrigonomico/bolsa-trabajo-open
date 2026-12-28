@extends('layouts.app')
@section('title','Postulantes')
@section('content')
@include('partials.localidades')
@include('partials.camara')
@php
    $extra=[
        'nivel_educativo'=>['Estudios',['primaria'=>'Primaria','secundaria'=>'Secundaria','terciario'=>'Terciario','universidad'=>'Universidad','cursando'=>'En curso']],
        'movilidad_propia'=>['Movilidad propia',['No','Sí']],
        'certificado_check'=>['Manipulación de alimentos',['Sin certificado','Con certificado']],
        'portal'=>['Origen',['Oficina','Portal público']],
        'sexo'=>['Sexo',['Femenino'=>'Femenino','Masculino'=>'Masculino','Otro'=>'Otro']],
    ];
    $active=collect(request()->only(array_merge(array_keys($extra),['edad_min','edad_max','carnets'])))->filter(fn($v)=>filled($v));
    $text=trim(implode(' ',request()->only('q','nombre','apellido')));
@endphp
<div class="nx finder">
<div class="rowx heading"><div><small>Bolsa de trabajo</small><h1>Postulantes</h1></div>
<a class="action" href="{{ route('postulantes.create') }}"><i data-lucide="user-round-plus"></i>Nuevo postulante</a></div>
<form class="card" id="filters" action="{{ route('busqueda') }}" method="get">
<div class="rowx searchline">
<label><i data-lucide="search"></i><input name="q" type="search" maxlength="120" aria-label="Buscar postulantes" value="{{ $text }}" placeholder="Nombre, DNI, teléfono, correo, profesión o experiencia"></label>
<button class="action">Buscar</button></div>
<div class="criteria">
<label>Profesión<select name="rubro_id"><option value="">Todas las profesiones</option>
@foreach($rubros as $r)<option value="{{ $r->id }}" @selected(request('rubro_id')==$r->id)>{{ $r->rubro }}</option>@endforeach</select></label>
<label>Localidad o código postal<input name="localidad" list="catalogo-localidades" data-search placeholder="Ej. Arroyo Seco o 2128" value="{{ request('localidad') }}"></label>

</div>
<details @if($active->isNotEmpty()) open @endif>
<summary>Más filtros {{ $active->count() ? '('.$active->count().')' : '' }}</summary>
<div class="criteria">
@foreach($extra as $key=>[$label,$values])
<label>{{ $label }}<select name="{{ $key }}"><option value="">Todos</option>
@foreach($values as $value=>$name)<option value="{{ $value }}" @selected(request($key)===(string)$value)>{{ $name }}</option>@endforeach
</select></label>
@endforeach
<div class="rowx">@foreach(['min'=>'Mínima','max'=>'Máxima'] as $key=>$label)
<label>Edad {{ mb_strtolower($label) }}<input type="number" min="0" max="120" name="edad_{{ $key }}" value="{{ request('edad_'.$key) }}"></label>
@endforeach</div>
</div>
<fieldset><legend>Licencias de conducir · debe contar con todas las seleccionadas</legend>
@foreach($carnets as $c)<label title="{{ $c->descripcion }}"><input type="checkbox" name="carnets[]" value="{{ $c->id }}" @checked(in_array($c->id,(array)request('carnets',[])))> {{ $c->tipo_carnet }}</label>@endforeach</fieldset>
<button class="action">Aplicar filtros</button>
</details>
<a class="reset-search" href="{{ route('busqueda') }}">Limpiar filtros</a>
</form>
<section class="card directory">
<div class="rowx"><h2>{{ $postulantes->total() }} {{ $postulantes->total()===1?'resultado':'resultados' }}</h2>
<select name="orden" form="filters" aria-label="Ordenar" onchange="this.form.requestSubmit()">
@foreach(['recientes'=>'Más recientes','apellido'=>'Apellido A–Z','antiguos'=>'Más antiguos'] as $key=>$label)
<option value="{{ $key }}" @selected(request('orden')===$key)>{{ $label }}</option>
@endforeach</select></div>
@if($postulantes->isEmpty())
<div class="blank">No hay perfiles con estos criterios.<a href="{{ route('busqueda') }}">Ver todos</a></div>
@else
<div class="table-scroll"><table><thead><tr><th>Postulante</th><th>Profesión y localidad</th><th>Contacto</th><th>Acciones</th></tr></thead><tbody>
@foreach($postulantes as $postulante)
<tr class="person">
<td><strong>{{ $postulante->apellido }}, {{ $postulante->nombre }}</strong><p>{{ $postulante->portal?'Portal':'Oficina' }} · {{ $postulante->created_at?->format('d/m/Y') }}</p></td>
<td>{{ $postulante->rubro?->rubro }}<p>{{ $postulante->localidad }}</p></td>
<td>{{ $postulante->telefono }}<p>{{ $postulante->email }}</p></td>

<td><div class="rowx">
<a href="{{ route('postulantes.cv.mostrar',$postulante) }}" target="_blank" rel="noopener" title="Ver CV">CV ↗</a>
<button title="Editar perfil" onclick="toggleForm({{ $postulante->id }})"><i data-lucide="pencil"></i></button>
@if(auth()->user()->rol==='admin')
<form action="{{ route('postulantes.destroy',$postulante) }}" method="POST" onsubmit="return confirm('¿Eliminar este perfil? Esta acción no se puede deshacer.')">@csrf @method('DELETE')
<button title="Eliminar perfil"><i data-lucide="trash-2"></i></button></form>
@endif</div></td></tr>
@include('partials.editar-postulante')
@endforeach
</tbody></table></div>
{{ $postulantes->links() }}
@endif
</section></div>
<script>
function toggleForm(id){document.getElementById('form-row-'+id).classList.toggle('hidden')}
const filters=document.getElementById('filters');
filters.addEventListener('formdata',({formData})=>{
 for(const [key,val] of [...formData])if(!val || (key==='orden' && val==='recientes'))formData.delete(key);
});
filters.addEventListener('change',event=>{
 if(event.target.matches('.criteria select') && !event.target.closest('details'))filters.requestSubmit();
});
</script>
@endsection
