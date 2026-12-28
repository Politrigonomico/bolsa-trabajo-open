<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8"/>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Actividad - {{ $actividad->fecha ? $actividad->fecha->format('d/m/Y') : 'Sin fecha' }}</title>
    <style>
        @page { size: A4; margin: 20mm; }
        body { font-family: "DejaVu Sans", "Helvetica", "Arial", sans-serif; color: #1f2937; line-height: 1.6; font-size: 11pt; }
        .header { border-bottom: 2px solid #3b82f6; padding-bottom: 10px; margin-bottom: 30px; }
        .logo-container { float: right; }
        .logo { height: 60px; }
        .title { font-size: 18pt; font-weight: bold; color: #111827; margin: 0; }
        .subtitle { font-size: 11pt; color: #6b7280; margin-top: 5px; }
        .info-box { background: #f9fafb; padding: 15px; border-radius: 8px; margin-bottom: 30px; border: 1px solid #e5e7eb; }
        .info-item { margin-bottom: 5px; }
        .info-label { font-weight: bold; color: #374151; width: 100px; display: inline-block; }
        .content { text-align: justify; white-space: pre-wrap; }
        .footer { position: fixed; bottom: 0; left: 0; right: 0; text-align: center; font-size: 9pt; color: #9ca3af; border-top: 1px solid #e5e7eb; padding-top: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo-container">
            {{-- Intentar cargar logo si existe --}}
            @php
                $logoPath = storage_path('app/private/marca/logo.png');
                $logoData = null;
                if(file_exists($logoPath)) {
                    $logoData = base64_encode(file_get_contents($logoPath));
                }
            @endphp
            @if($logoData)
                <img src="data:image/png;base64,{{ $logoData }}" class="logo">
            @endif
        </div>
        <h1 class="title">Registro de Actividad</h1>
        <div class="subtitle">Oficina de Empleo - {{ config('municipio.institucion') }}</div>
    </div>

    <div class="info-box">
        <div class="info-item">
            <span class="info-label">Fecha:</span>
            <span>{{ $actividad->fecha ? $actividad->fecha->format('d/m/Y') : 'Sin fecha' }}</span>
        </div>
        <div class="info-item">
            <span class="info-label">Categoría:</span>
            <span style="text-transform: uppercase; font-weight: bold; color: #3b82f6;">{{ $actividad->categoria ?? 'General' }}</span>
        </div>
        @if($actividad->titulo)
        <div class="info-item">
            <span class="info-label">Asunto:</span>
            <span style="font-size: 12pt; font-weight: bold;">{{ $actividad->titulo }}</span>
        </div>
        @endif
    </div>

    <div class="content">{!! nl2br(e($actividad->descripcion ?? '')) !!}</div>

    <div class="footer">
        Documento generado el {{ date('d/m/Y H:i') }} - Sistema de Gestión de Bolsa de Trabajo
    </div>
</body>
</html>
