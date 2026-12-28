<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Sistema Fuera de Servicio - Bolsa de Trabajo</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet" />
    <style>
        body {
            font-family: 'Outfit', sans-serif;
        }
        .bg-pattern {
            background-color: #f8fafc;
            background-image: radial-gradient(#cbd5e1 1px, transparent 1px), radial-gradient(#cbd5e1 1px, #f8fafc 1px);
            background-size: 40px 40px;
            background-position: 0 0, 20px 20px;
        }
    </style>
</head>
<body class="bg-pattern min-h-screen flex items-center justify-center p-4">

    <div class="max-w-xl w-full bg-white/80 backdrop-blur-md border border-gray-100 shadow-2xl rounded-2xl p-8 md:p-10 text-center relative overflow-hidden">
        
        {{-- Barra decorativa superior --}}
        <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-green-500 via-emerald-600 to-blue-500"></div>

        {{-- Icono Animado Reloj --}}
        <div class="mx-auto w-24 h-24 bg-orange-50 rounded-full flex items-center justify-center mb-6 text-orange-600 shadow-inner">
            <svg class="w-12 h-12 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
        </div>

        {{-- Encabezado --}}
        <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight mb-2">Sistema Fuera de Servicio</h1>
        <p class="text-gray-500 font-medium mb-6">Medida de Seguridad y Control Operativo</p>

        {{-- Mensaje Informativo --}}
        <div class="bg-slate-50 border border-slate-100 rounded-xl p-6 mb-6 text-left">
            <p class="text-gray-700 text-sm leading-relaxed mb-4">
                Para resguardar la integridad y seguridad de la base de datos de la <strong>Oficina de Empleo de la Comuna de Fighiera</strong>, el sistema se encuentra inactivo fuera del horario laboral.
            </p>
            
            <div class="border-t border-slate-200 pt-4">
                <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Horario de Atención</h3>
                <div class="flex items-center space-x-2 text-gray-800 font-semibold text-sm mb-1">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    <span>Lunes a Viernes</span>
                </div>
                <div class="flex items-center space-x-2 text-gray-800 font-semibold text-sm">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span>06:00 hs a 14:00 hs (Arg)</span>
                </div>
            </div>
        </div>

        {{-- Reloj de servidor interactivo --}}
        <div class="text-xs font-semibold text-gray-400 flex justify-center items-center gap-2">
            <span class="inline-block w-2 h-2 rounded-full bg-orange-400 animate-ping"></span>
            <span>Hora en Argentina: <strong id="server-time">{{ \Carbon\Carbon::now('America/Argentina/Buenos_Aires')->format('H:i:s') }}</strong></span>
        </div>

        <div class="mt-8 border-t border-gray-100 pt-6">
            
            <p class="text-[11px] text-gray-400 mt-2">&copy; {{ date('Y') }} Oficina De Empleo — Comuna de Fighiera</p>
        </div>

    </div>

    <script>
        // Reloj digital en tiempo real en base a la hora de Argentina
        let serverTimeElement = document.getElementById('server-time');
        let [hours, minutes, seconds] = "{{ \Carbon\Carbon::now('America/Argentina/Buenos_Aires')->format('H:i:s') }}".split(':').map(Number);

        setInterval(() => {
            seconds++;
            if (seconds >= 60) {
                seconds = 0;
                minutes++;
                if (minutes >= 60) {
                    minutes = 0;
                    hours++;
                    if (hours >= 24) {
                        hours = 0;
                    }
                }
            }

            let pad = (num) => String(num).padStart(2, '0');
            serverTimeElement.textContent = `${pad(hours)}:${pad(minutes)}:${pad(seconds)}`;
        }, 1000);
    </script>
</body>
</html>
