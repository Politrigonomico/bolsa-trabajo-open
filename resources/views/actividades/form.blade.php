@extends('layouts.app')

@section('title', (isset($actividad) ? 'Editar' : 'Nueva') . ' Actividad - Bolsa de Trabajo')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <div class="mb-8">
        <a href="{{ route('actividades.index') }}" class="text-blue-600 hover:text-blue-800 font-medium flex items-center mb-4">
            <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            Volver al listado
        </a>
        <h1 class="text-3xl font-extrabold text-gray-900">{{ isset($actividad) ? 'Editar Actividad' : 'Registrar Nueva Actividad' }}</h1>
        <p class="text-gray-600 mt-1">Complete los detalles de la actividad realizada.</p>
    </div>

    @if($errors->any())
        <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-r-lg shadow-sm">
            <div class="flex items-center">
                <svg class="w-5 h-5 text-red-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <h3 class="text-sm font-bold text-red-800">Por favor, revise los errores en el formulario:</h3>
            </div>
            <ul class="mt-2 list-disc list-inside text-xs text-red-700 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
        <form action="{{ isset($actividad) ? route('actividades.update', $actividad) : route('actividades.store') }}" method="POST" class="p-8">
            @csrf
            @if(isset($actividad))
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                {{-- Fecha --}}
                <div>
                    <label for="fecha" class="block text-sm font-semibold text-gray-700 mb-2">Fecha</label>
                    <input type="date" name="fecha" id="fecha" 
                        value="{{ old('fecha', (isset($actividad) && $actividad->fecha) ? $actividad->fecha->format('Y-m-d') : date('Y-m-d')) }}" 
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 @error('fecha') border-red-500 @enderror">
                    @error('fecha')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Categoría --}}
                <div>
                    <label for="categoria" class="block text-sm font-semibold text-gray-700 mb-2">Categoría</label>
                    <select name="categoria" id="categoria" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 @error('categoria') border-red-500 @enderror">
                        <option value="">-- Sin categoría --</option>
                        @foreach($categorias as $cat)
                            <option value="{{ $cat }}" {{ old('categoria', $actividad->categoria ?? '') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                    @error('categoria')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Título --}}
                <div>
                    <label for="titulo" class="block text-sm font-semibold text-gray-700 mb-2">Asunto / Resumen</label>
                    <input type="text" name="titulo" id="titulo" 
                        value="{{ old('titulo', $actividad->titulo ?? '') }}" 
                        placeholder="Ej: Escuela Técnica"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 @error('titulo') border-red-500 @enderror">
                    @error('titulo')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Descripción --}}
            <div class="mb-4">
                <label for="descripcion" class="block text-sm font-semibold text-gray-700 mb-2">Descripción Detallada</label>
                <textarea name="descripcion" id="descripcion" rows="12" 
                    placeholder="Escriba aquí todo lo relevante de la actividad..."
                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 @error('descripcion') border-red-500 @enderror">{{ old('descripcion', $actividad->descripcion ?? '') }}</textarea>
                @error('descripcion')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-8 flex items-center">
                <input type="checkbox" name="es_pendiente" id="es_pendiente" value="1" 
                    {{ old('es_pendiente', $actividad->es_pendiente ?? false) ? 'checked' : '' }}
                    class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                <label for="es_pendiente" class="ml-2 block text-sm font-semibold text-gray-700">
                    Marcar como Pendiente / Recordatorio (Aparecerá en el inicio)
                </label>
            </div>

            <div class="flex flex-col sm:flex-row justify-end items-center space-y-4 sm:space-y-0 sm:space-x-4">
                <a href="{{ route('actividades.index') }}" class="text-gray-500 hover:text-gray-700 font-medium w-full sm:w-auto text-center">Cancelar</a>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-lg shadow-md transition-all transform hover:-translate-y-1 w-full sm:w-auto">
                    {{ isset($actividad) ? 'Actualizar Registro' : 'Guardar Actividad' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
