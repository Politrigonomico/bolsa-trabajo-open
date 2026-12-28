<?php

namespace App\Http\Controllers;

use App\Models\Actividad;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class ActividadController extends Controller
{
    public function index(Request $request)
    {
        $query = Actividad::orderBy('fecha', 'desc')->orderBy('created_at', 'desc');

        if ($request->filled('desde')) {
            $query->whereDate('fecha', '>=', $request->desde);
        }
        if ($request->filled('hasta')) {
            $query->whereDate('fecha', '<=', $request->hasta);
        }
        if ($request->filled('categoria')) {
            $query->where('categoria', $request->categoria);
        }

        $actividades = $query->paginate(30);
        $categorias = ['Reunión', 'Consulta', 'Coordinación', 'Charla / Capacitación', 'Trámite', 'Otro'];
        
        return view('actividades.index', compact('actividades', 'categorias'));
    }

    public function create()
    {
        $categorias = ['Reunión', 'Consulta', 'Coordinación', 'Charla / Capacitación', 'Trámite', 'Otro'];
        return view('actividades.form', compact('categorias'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'fecha' => 'nullable|date',
            'categoria' => 'nullable|string|max:100',
            'titulo' => 'nullable|string|max:255',
            'descripcion' => 'nullable|string',
            'es_pendiente' => 'nullable|boolean',
        ]);

        if (empty($validated['fecha'])) {
            $validated['fecha'] = date('Y-m-d');
        }
        if (!isset($validated['descripcion'])) {
            $validated['descripcion'] = '';
        }

        // Autodetección de recordatorios si no viene marcado explícitamente
        if (!$request->has('es_pendiente')) {
            $keywords = ['mañana', 'proximo', 'próximo', 'reunion', 'reunión', 'cita', 'pendiente', 'coordinar', 'llamar'];
            $texto = strtolower(($validated['titulo'] ?? '') . ' ' . ($validated['descripcion'] ?? ''));
            foreach ($keywords as $word) {
                if (str_contains($texto, $word)) {
                    $validated['es_pendiente'] = true;
                    break;
                }
            }
            // También si la fecha es futura
            if (!empty($validated['fecha']) && Carbon::parse($validated['fecha'])->isFuture()) {
                $validated['es_pendiente'] = true;
            }
        } else {
            $validated['es_pendiente'] = $request->boolean('es_pendiente');
        }

        Actividad::create($validated);

        return redirect()->route('actividades.index')->with('success', 'Actividad registrada correctamente.');
    }

    public function edit(Actividad $actividad)
    {
        $categorias = ['Reunión', 'Consulta', 'Coordinación', 'Charla / Capacitación', 'Trámite', 'Otro'];
        return view('actividades.form', compact('actividad', 'categorias'));
    }

    public function update(Request $request, Actividad $actividad)
    {
        $validated = $request->validate([
            'fecha' => 'nullable|date',
            'categoria' => 'nullable|string|max:100',
            'titulo' => 'nullable|string|max:255',
            'descripcion' => 'nullable|string',
            'es_pendiente' => 'nullable|boolean',
            'completada' => 'nullable|boolean',
        ]);

        if (empty($validated['fecha'])) {
            $validated['fecha'] = $actividad->fecha ? $actividad->fecha->format('Y-m-d') : date('Y-m-d');
        }
        if (!isset($validated['descripcion'])) {
            $validated['descripcion'] = '';
        }

        $validated['es_pendiente'] = $request->has('es_pendiente');
        $validated['completada'] = $request->has('completada');

        $actividad->update($validated);

        return redirect()->route('actividades.index')->with('success', 'Actividad actualizada correctamente.');
    }

    public function completar(Actividad $actividad)
    {
        $actividad->update(['completada' => !$actividad->completada]);
        return back()->with('success', 'Estado de la tarea actualizado.');
    }

    public function destroy(Actividad $actividad)
    {
        $actividad->delete();
        return redirect()->route('actividades.index')->with('success', 'Actividad eliminada.');
    }

    public function reportePdf(Request $request)
    {
        $query = Actividad::orderBy('fecha', 'asc')->orderBy('created_at', 'asc');
        $rango = $request->input('rango', 'personalizado');
        $hoy = Carbon::today();
        $titulo_reporte = 'Reporte de Actividades';

        switch ($rango) {
            case 'dia':
                $query->whereDate('fecha', $hoy);
                $titulo_reporte = 'Resumen Diario - ' . $hoy->format('d/m/Y');
                break;
            case 'semana':
                $inicioSemana = $hoy->copy()->startOfWeek();
                $finSemana = $hoy->copy()->endOfWeek();
                $query->whereBetween('fecha', [$inicioSemana, $finSemana]);
                $titulo_reporte = 'Resumen Semanal - Semana del ' . $inicioSemana->format('d/m') . ' al ' . $finSemana->format('d/m') . ' de ' . ucfirst($hoy->translatedFormat('F Y'));
                break;
            case 'mes':
                $query->whereMonth('fecha', $hoy->month)->whereYear('fecha', $hoy->year);
                $titulo_reporte = 'Resumen Mensual - ' . ucfirst($hoy->translatedFormat('F Y'));
                break;
            default:
                if ($request->filled('desde')) $query->whereDate('fecha', '>=', $request->desde);
                if ($request->filled('hasta')) $query->whereDate('fecha', '<=', $request->hasta);
                $titulo_reporte = 'Reporte Personalizado';
        }

        if ($request->filled('categoria')) {
            $query->where('categoria', $request->categoria);
        }

        $actividades = $query->get();
        
        $pdf = Pdf::loadView('pdf.reporte_actividades', [
            'actividades' => $actividades,
            'titulo' => $titulo_reporte,
            'rango' => $rango
        ]);
        
        $pdf->setPaper('A4', 'portrait');
        return $pdf->stream('reporte_' . $rango . '_' . date('Y-m-d') . '.pdf');
    }

    public function pdf(Actividad $actividad)
    {
        $pdf = Pdf::loadView('pdf.actividad', compact('actividad'));
        $fechaStr = $actividad->fecha ? $actividad->fecha->format('Y-m-d') : 'sin-fecha';
        return $pdf->stream('actividad_' . $fechaStr . '.pdf');
    }
}
