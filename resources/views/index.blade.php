@extends('layouts.app')

@section('title', 'Inicio - Bolsa de Trabajo')

@section('content')
<div class="w-full mx-auto px-4 py-8">
    
    {{-- Encabezado Principal --}}
    <div class="text-center mb-10">
        <h1 class="text-4xl font-extrabold text-gray-900 mb-2">Portal de CV - Comuna De Fighiera</h1>
        <p class="text-lg text-gray-600">Gestión integral de postulantes y empresas de la localidad.</p>
    </div>

    {{-- Tarjetas de Estadísticas y Accesos Rápidos --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
        
        <!-- Tarjeta Postulantes -->
        <div class="bg-white rounded-xl shadow-md p-6 border-t-4 border-blue-500 flex flex-col justify-between hover:shadow-lg transition-shadow">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Postulantes</p>
                    <h3 class="text-4xl font-bold text-gray-800 mt-2">{{ $stats['postulantes'] }}</h3>
                </div>
                <div class="text-blue-500 bg-blue-100 p-3 rounded-lg">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                </div>
            </div>
            <p class="text-gray-600 text-sm mt-2">Postulantes registrados actualmente.</p>
            <a href="{{ route('busqueda') }}" class="mt-4 text-blue-600 hover:text-blue-800 font-medium text-sm flex items-center">
                Ver listado completo <span class="ml-1">→</span>
            </a>
        </div>

        <!-- Tarjeta Empresas -->
        <div class="bg-white rounded-xl shadow-md p-6 border-t-4 border-green-500 flex flex-col justify-between hover:shadow-lg transition-shadow">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Empresas</p>
                    <h3 class="text-4xl font-bold text-gray-800 mt-2">{{ $stats['empresas'] }}</h3>
                </div>
                <div class="text-green-500 bg-green-100 p-3 rounded-lg">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                </div>
            </div>
            <p class="text-gray-600 text-sm mt-2">Empresas cargadas en el sistema.</p>
            <a href="{{ route('buscar_empresa') }}" class="mt-4 text-green-600 hover:text-green-800 font-medium text-sm flex items-center">
                Ver empresas <span class="ml-1">→</span>
            </a>
        </div>

        <!-- Tarjeta Informes -->
        <div class="bg-white rounded-xl shadow-md p-6 border-t-4 border-purple-500 flex flex-col justify-between hover:shadow-lg transition-shadow">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Reportes</p>
                    <h3 class="text-2xl font-bold mt-2 text-purple-700">Informes</h3>
                </div>
                <div class="text-purple-500 bg-purple-100 p-3 rounded-lg">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
            </div>
            <p class="text-gray-600 text-sm mt-2">Generar y consultar estadísticas en PDF.</p>
            <a href="{{ route('informes.index') }}" class="mt-4 text-purple-600 hover:text-purple-800 font-medium text-sm flex items-center">
                Ir a informes <span class="ml-1">→</span>
            </a>
        </div>

        <!-- Tarjeta Actividades -->
        <div class="bg-white rounded-xl shadow-md p-6 border-t-4 border-orange-500 flex flex-col justify-between hover:shadow-lg transition-shadow">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Bitácora</p>
                    <h3 class="text-2xl font-bold mt-2 text-orange-600">Actividades</h3>
                </div>
                <div class="text-orange-500 bg-orange-100 p-3 rounded-lg">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                </div>
            </div>
            <p class="text-gray-600 text-sm mt-2">Registrar reuniones y coordinaciones diarias.</p>
            <a href="{{ route('actividades.index') }}" class="mt-4 text-orange-600 hover:text-orange-800 font-medium text-sm flex items-center">
                Ver bitácora <span class="ml-1">→</span>
            </a>
        </div>
    </div>

    {{-- Botones de Acción Rápida --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">
        <a href="{{ route('postulantes.create') }}" class="flex items-center justify-center p-4 bg-blue-600 text-white rounded-xl shadow-lg hover:bg-blue-700 transition-all transform hover:-translate-y-1">
            <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
            <span class="text-lg font-bold">Nuevo Postulante</span>
        </a>
        <a href="{{ route('empresas.create') }}" class="flex items-center justify-center p-4 bg-green-600 text-white rounded-xl shadow-lg hover:bg-green-700 transition-all transform hover:-translate-y-1">
            <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
            <span class="text-lg font-bold">Nueva Empresa</span>
        </a>
    </div>

    {{-- Fila de Pendientes y Últimos Registros --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-10">
        {{-- Recordatorios / Pendientes (Nuevo) --}}
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-orange-100 h-full">
                <div class="bg-orange-50 px-6 py-4 border-b border-orange-100 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-orange-800 flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Pendientes y Citas
                    </h3>
                    <span class="bg-orange-200 text-orange-800 text-xs font-bold px-2 py-1 rounded-full">{{ $stats['pendientes']->count() }}</span>
                </div>
                <div class="p-4 space-y-4 max-h-[400px] overflow-y-auto">
                    @forelse($stats['pendientes'] as $pendiente)
                        <div class="p-3 rounded-lg border {{ ($pendiente->fecha && $pendiente->fecha->isToday()) ? 'bg-orange-50 border-orange-200' : 'bg-gray-50 border-gray-100' }}">
                            <div class="flex justify-between items-start mb-1">
                                <span class="text-xs font-bold uppercase {{ ($pendiente->fecha && $pendiente->fecha->isToday()) ? 'text-orange-600' : 'text-gray-500' }}">
                                    {{ $pendiente->fecha ? ($pendiente->fecha->isToday() ? 'Hoy' : ($pendiente->fecha->isTomorrow() ? 'Mañana' : $pendiente->fecha->format('d/m/Y'))) : 'Sin fecha' }}
                                </span>
                                <span class="text-[10px] px-2 py-0.5 rounded font-bold text-white uppercase {{ 
                                    match($pendiente->categoria) {
                                        'Reunión' => 'bg-purple-600',
                                        'Consulta' => 'bg-emerald-600',
                                        'Coordinación' => 'bg-amber-600',
                                        'Charla / Capacitación' => 'bg-indigo-600',
                                        'Trámite' => 'bg-slate-600',
                                        default => 'bg-gray-600'
                                    }
                                }}">{{ $pendiente->categoria }}</span>
                            </div>
                            <h4 class="font-bold text-gray-800 text-sm mb-1">{{ $pendiente->titulo ?? 'Sin título' }}</h4>
                            <p class="text-xs text-gray-600 line-clamp-2 mb-2">{{ $pendiente->descripcion }}</p>
                            <form action="{{ route('actividades.completar', $pendiente) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="text-[10px] font-bold text-blue-600 hover:text-blue-800 flex items-center">
                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    Marcar como hecho
                                </button>
                            </form>
                        </div>
                    @empty
                        <div class="text-center py-8">
                            <svg class="w-12 h-12 mx-auto text-gray-200 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <p class="text-gray-400 text-sm">No tienes tareas pendientes.</p>
                        </div>
                    @endforelse
                </div>
                <div class="bg-gray-50 p-3 text-center border-t border-gray-100">
                    <a href="{{ route('actividades.index') }}" class="text-xs font-bold text-blue-600 hover:underline">Ver todas las actividades</a>
                </div>
            </div>
        </div>

        {{-- Últimos Registros (Postulantes) --}}
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-100 h-full">
                <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-bold text-gray-800">Últimos Postulantes Registrados</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
                            <tr>
                                <th class="px-6 py-3 font-semibold">Apellido y Nombre</th>
                                <th class="px-6 py-3 font-semibold text-right">Fecha de Carga</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($stats['ultimos'] as $postulante)
                            <tr class="hover:bg-blue-50 transition-colors">
                                <td class="px-6 py-4 font-medium text-gray-700">
                                    {{ $postulante->apellido }}, {{ $postulante->nombre }}
                                </td>
                                <td class="px-6 py-4 text-right text-gray-500 text-sm">
                                    {{ $postulante->created_at->diffForHumans() }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="2" class="px-6 py-8 text-center text-gray-400">No hay registros recientes.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection