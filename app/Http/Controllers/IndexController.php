<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Postulante;
use App\Models\Empresa;
use App\Models\Actividad;
use Carbon\Carbon;

class IndexController extends Controller
{
    public function index()
    {
        // Agrupamos todo en un solo array para que la vista sea más limpia
        $stats = [
            'postulantes' => Postulante::count(),
            'empresas'    => Empresa::count(),
            'ultimos'     => Postulante::latest()->take(5)->get(),
            'pendientes'  => Actividad::where('es_pendiente', true)
                                ->where('completada', false)
                                ->orderBy('fecha', 'asc')
                                ->get(),
        ];

        return view('index', compact('stats'));
    }
}