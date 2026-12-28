<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8"/>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Reporte de Actividades</title>
    <style>
        @page { size: A4; margin: 15mm; }
        body { font-family: "DejaVu Sans", "Helvetica", "Arial", sans-serif; color: #1f2937; line-height: 1.5; font-size: 10pt; }
        .header { border-bottom: 2px solid #3b82f6; padding-bottom: 10px; margin-bottom: 20px; }
        .logo-container { float: right; }
        .logo { height: 50px; }
        .title { font-size: 16pt; font-weight: bold; color: #111827; margin: 0; }
        .subtitle { font-size: 10pt; color: #6b7280; }
        
        .filter-info { font-size: 9pt; color: #4b5563; margin-bottom: 20px; font-style: italic; }
        
        .date-group { margin-top: 25px; border-bottom: 1px solid #e5e7eb; padding-bottom: 5px; }
        .date-title { font-size: 12pt; font-weight: bold; color: #2563eb; background: #eff6ff; padding: 5px 10px; border-radius: 4px; }
        
        .activity-item { margin-top: 15px; margin-bottom: 15px; page-break-inside: avoid; border-left: 3px solid #d1d5db; padding-left: 15px; }
        .activity-meta { font-size: 9pt; margin-bottom: 5px; }
        .activity-cat { font-weight: bold; color: #3b82f6; text-transform: uppercase; }
        .activity-title { font-weight: bold; font-size: 11pt; color: #111827; margin-bottom: 5px; }
        .activity-desc { text-align: justify; white-space: pre-wrap; }
        
        .footer { position: fixed; bottom: 0; left: 0; right: 0; text-align: center; font-size: 8pt; color: #9ca3af; border-top: 1px solid #e5e7eb; padding-top: 8px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo-container">
            @php
                $logoPath = storage_path('app/private/marca/logo.png');
                $logoData = null;
                if(file_exists($logoPath)) { $logoData = base64_encode(file_get_contents($logoPath)); }
            @endphp
            @if($logoData) <img src="data:image/png;base64,{{ $logoData }}" class="logo"> @endif
        </div>
        <h1 class="title">{{ $titulo }}</h1>
        <div class="subtitle">Oficina de Empleo - {{ config('municipio.institucion') }}</div>
    </div>

    @if($rango === 'personalizado')
    <div class="filter-info">
        Filtros aplicados: 
        Periodo personalizado
        @if(request('categoria')) | Categoría: {{ request('categoria') }} @endif
    </div>
    @endif

    @php
        $currentDate = null;
    @endphp

    @forelse($actividades as $actividad)
        @php $fechaStr = $actividad->fecha ? $actividad->fecha->format('Y-m-d') : 'sin-fecha'; @endphp
        @if($currentDate !== $fechaStr)
            <div class="date-group">
                <div class="date-title">
                    {{ $actividad->fecha ? $actividad->fecha->format('d/m/Y') : 'Sin Fecha' }}
                    @if($actividad->fecha)
                    - {{ 
                        [
                            'Monday' => 'lunes', 'Tuesday' => 'martes', 'Wednesday' => 'miércoles', 
                            'Thursday' => 'jueves', 'Friday' => 'viernes', 'Saturday' => 'sábado', 'Sunday' => 'domingo'
                        ][$actividad->fecha->format('l')] ?? $actividad->fecha->translatedFormat('l') 
                    }}
                    @endif
                </div>
            </div>
            @php $currentDate = $fechaStr; @endphp
        @endif

        <div class="activity-item">
            <div class="activity-meta">
                <span style="font-size: 7.5pt; background: #e5e7eb; color: #4b5563; padding: 2px 6px; border-radius: 4px; font-weight: bold; margin-right: 6px; display: inline-block; vertical-align: middle;">{{ $actividad->fecha ? $actividad->fecha->format('d/m') : '-' }}</span>
                <span class="activity-cat">[{{ $actividad->categoria ?? 'General' }}]</span>
            </div>
            @if($actividad->titulo)
                <div class="activity-title">{{ $actividad->titulo }}</div>
            @endif
            <div class="activity-desc">{{ $actividad->descripcion ?? '' }}</div>
        </div>
    @empty
        <p style="text-align: center; margin-top: 50px; color: #9ca3af;">No hay actividades registradas para el periodo seleccionado.</p>
    @endforelse

    <div class="footer">
        Reporte generado el {{ date('d/m/Y H:i') }} - Sistema de Gestión de Bolsa de Trabajo
    </div>
</body>
</html>
