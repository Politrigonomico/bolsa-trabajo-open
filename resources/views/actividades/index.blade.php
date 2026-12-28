@extends('layouts.app')

@section('title', 'Registro de Actividades - Bolsa de Trabajo')

@section('content')
<div class="w-full mx-auto">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-900">Registro de Actividades</h1>
            <p class="text-gray-600 mt-1">Bitácora diaria de reuniones, consultas y coordinaciones.</p>
        </div>
        <div class="flex space-x-2">
            <a href="{{ route('actividades.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900 focus:outline-none focus:border-blue-900 focus:ring ring-blue-300 disabled:opacity-25 transition ease-in-out duration-150 shadow-md">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                Nueva Actividad
            </a>
        </div>
    </div>

    {{-- Filtros y Exportaciones Rápidas --}}
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 mb-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- Columna 1: Categoría --}}
            <div>
                <form action="{{ route('actividades.index') }}" method="GET">
                    <label class="block text-sm font-bold text-gray-700 mb-2">Filtrar por Categoría</label>
                    <div class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-2">
                        <select name="categoria" class="flex-1 rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 font-medium w-full">
                            <option value="">Todas las categorías</option>
                            @foreach($categorias as $cat)
                                <option value="{{ $cat }}" {{ request('categoria') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded-lg hover:bg-black transition font-bold text-sm w-full sm:w-auto">
                            Ver
                        </button>
                    </div>
                </form>
            </div>

            {{-- Columna 2: Reportes Rápidos --}}
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Reportes del Periodo Actual</label>
                <div class="grid grid-cols-3 gap-2">
                    <a href="{{ route('actividades.reporte.pdf', ['rango' => 'dia', 'categoria' => request('categoria')]) }}" target="_blank" class="bg-red-600 text-white px-3 py-2 rounded-lg font-bold text-[10px] uppercase tracking-wider hover:bg-red-700 transition flex items-center justify-center shadow-sm text-center">
                        Hoy
                    </a>
                    <a href="{{ route('actividades.reporte.pdf', ['rango' => 'semana', 'categoria' => request('categoria')]) }}" target="_blank" class="bg-red-600 text-white px-3 py-2 rounded-lg font-bold text-[10px] uppercase tracking-wider hover:bg-red-700 transition flex items-center justify-center shadow-sm text-center">
                        Semana
                    </a>
                    <a href="{{ route('actividades.reporte.pdf', ['rango' => 'mes', 'categoria' => request('categoria')]) }}" target="_blank" class="bg-red-600 text-white px-3 py-2 rounded-lg font-bold text-[10px] uppercase tracking-wider hover:bg-red-700 transition flex items-center justify-center shadow-sm text-center">
                        Mes
                    </a>
                </div>
            </div>

            {{-- Columna 3: Búsqueda Histórica / Personalizada --}}
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Búsqueda Histórica / PDF</label>
                <form action="{{ route('actividades.reporte.pdf') }}" method="GET" target="_blank" class="flex flex-col space-y-2">
                    <input type="hidden" name="categoria" value="{{ request('categoria') }}">
                    <input type="hidden" name="rango" value="personalizado">
                    
                    <div class="grid grid-cols-2 gap-2">
                        <input type="date" name="desde" class="w-full text-xs rounded-lg border-gray-300 py-1.5" title="Desde">
                        <input type="date" name="hasta" class="w-full text-xs rounded-lg border-gray-300 py-1.5" title="Hasta">
                    </div>
                    
                    <button type="submit" class="w-full bg-red-50 text-red-700 border border-red-200 px-4 py-1.5 rounded-lg font-bold text-xs uppercase hover:bg-red-100 transition">
                        Exportar Rango Seleccionado
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Lista de Actividades --}}
    @php
        $actividadesAgrupadas = $actividades->groupBy(function($item) {
            return $item->fecha ? $item->fecha->format('Y-m-d') : 'sin-fecha';
        });
    @endphp

    @forelse($actividadesAgrupadas as $fecha => $items)
        <div class="mb-10">
            <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-lg mr-2">
                    {{ $fecha !== 'sin-fecha' ? \Carbon\Carbon::parse($fecha)->format('d/m/Y') : 'Sin Fecha' }}
                </span>
                @if($fecha !== 'sin-fecha')
                <span class="text-sm text-gray-500 font-normal">
                    ({{ [
                        'Monday' => 'lunes', 'Tuesday' => 'martes', 'Wednesday' => 'miércoles', 
                        'Thursday' => 'jueves', 'Friday' => 'viernes', 'Saturday' => 'sábado', 'Sunday' => 'domingo'
                    ][\Carbon\Carbon::parse($fecha)->format('l')] ?? \Carbon\Carbon::parse($fecha)->translatedFormat('l') }})
                </span>
                @endif
            </h2>

            <div class="grid grid-cols-1 gap-4">
                @foreach($items as $actividad)
                    <div class="bg-white p-4 md:p-5 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow relative group">
                        <div class="flex flex-col md:flex-row justify-between items-start">
                            <div class="flex-1 w-full">
                                <div class="flex flex-wrap items-center mb-3 gap-y-2">
                                    <span class="px-2.5 py-1 rounded-md text-[11px] font-black uppercase tracking-wider shadow-sm {{ 
                                        match($actividad->categoria) {
                                            'Reunión' => 'bg-purple-600 text-white',
                                            'Consulta' => 'bg-emerald-600 text-white',
                                            'Coordinación' => 'bg-amber-600 text-white',
                                            'Charla / Capacitación' => 'bg-indigo-600 text-white',
                                            'Trámite' => 'bg-slate-600 text-white',
                                            default => 'bg-gray-600 text-white'
                                        }
                                    }}">
                                        {{ $actividad->categoria ?? 'General' }}
                                    </span>
                                    
                                    @if($actividad->es_pendiente)
                                        <span class="ml-0 md:ml-2 px-2.5 py-1 rounded-md text-[10px] font-black uppercase shadow-sm {{ $actividad->completada ? 'bg-gray-200 text-gray-600 line-through' : 'bg-red-100 text-red-700 border border-red-200' }}">
                                            {{ $actividad->completada ? 'Completado' : 'Pendiente' }}
                                        </span>
                                    @endif

                                    @if($actividad->titulo)
                                        <h3 class="w-full md:w-auto md:ml-3 mt-1 md:mt-0 font-extrabold text-gray-900 text-lg leading-tight">{{ $actividad->titulo }}</h3>
                                    @endif
                                </div>
                                <div class="text-gray-600 whitespace-pre-wrap text-sm leading-relaxed">
                                    {{ $actividad->descripcion }}
                                </div>
                            </div>
                            
                            <div class="flex items-center space-x-1 mt-4 md:mt-0 md:opacity-0 group-hover:opacity-100 transition-opacity w-full md:w-auto justify-end border-t md:border-t-0 pt-3 md:pt-0 border-gray-100">
                                <a href="{{ route('actividades.pdf', $actividad) }}" target="_blank" class="p-2 text-red-500 hover:bg-red-50 rounded-lg transition" title="Ver PDF">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                                </a>
                                <a href="{{ route('actividades.edit', $actividad) }}" class="p-2 text-blue-500 hover:bg-blue-50 rounded-lg transition" title="Editar">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                </a>
                                <form action="{{ route('actividades.destroy', $actividad) }}" method="POST" class="inline" onsubmit="return confirm('¿Está seguro de eliminar esta actividad?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition" title="Eliminar">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @empty
        <div class="bg-white rounded-xl shadow-lg p-12 text-center text-gray-400 border border-gray-100">
            <svg class="w-16 h-16 mx-auto mb-4 text-gray-100" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
            <p class="text-xl font-medium text-gray-500">No se encontraron actividades registradas.</p>
            <p class="mt-2">Use el botón "Nueva Actividad" para comenzar a registrar su día.</p>
        </div>
    @endforelse

    <div class="mt-8">
        {{ $actividades->links() }}
    </div>
</div>
@endsection
