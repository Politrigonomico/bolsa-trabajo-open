<?php
namespace App\Http\Controllers;

use App\Models\{Postulante,Empresa,Actividad};
use Illuminate\Http\Request;

class IndexController extends Controller
{
    public function index(Request $request)
    {
        $db=\Illuminate\Support\Facades\DB::class;

        $today = now('America/Argentina/Buenos_Aires');
        $months = $request->integer('meses') === 12 ? 12 : 6;
        $start = $today->copy()->startOfMonth()->subMonths($months-1);
        $labels = collect(range(0,$months-1))->map(fn($i)=>$start->copy()->addMonths($i));
        $pending = Actividad::where('es_pendiente',true)->where('completada',false);
        $rows = Postulante::where('created_at','>=',$start->copy()->setTimezone(config('app.timezone')))
            ->selectRaw($db::getDriverName()==='sqlite'
                ? "strftime('%Y-%m',created_at,'-3 hours') AS periodo, COUNT(*) AS total"
                : "DATE_FORMAT(CONVERT_TZ(created_at, '+00:00', '-03:00'), '%Y-%m') AS periodo, COUNT(*) AS total")
            ->groupBy('periodo')->pluck('total','periodo');
        $series = $labels->map(fn($d)=>$rows[$d->format('Y-m')] ?? 0)->all();
        $counts = [Postulante::count(),Empresa::count(),$pending->count(),end($series)];
        $tasks = $pending->orderBy('fecha')->limit(3)->get();
        $recent = Postulante::latest()->limit(4)->get();
        $consulta=auth()->user()->rol==='consulta';
        $impacto=[
            $db::table('vacantes')->where('cerrada',false)->count(),
            $db::table('movimientos')->where('estado','derivado')->distinct()->count('candidatura_id'),
            $db::table('candidaturas')->where('estado','contratado')->count(),
            $db::table('candidaturas')->where('estado','contratado')->distinct()->count('postulante_id')
        ];
        return view('index',compact('impacto','consulta','today','months','labels','series','counts','tasks','recent'));
    }
}
