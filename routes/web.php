<?php

use App\Http\Controllers\ActividadController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ConfiguracionController;
use App\Http\Controllers\EmpresaController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\InformeController;
use App\Http\Controllers\PostulanteController;
use App\Models\Empresa;
use App\Models\Postulante;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/fuera-de-servicio', function () {
    return view('errors.offline');
})->name('offline');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login')->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::middleware('auth')->group(function () {
    Route::get('/', [IndexController::class, 'index'])->name('index');
    Route::prefix('postulantes')->name('postulantes.')->group(function () {
        Route::get('/', [PostulanteController::class, 'index'])->name('index');
        Route::get('/nuevo', [PostulanteController::class, 'create'])->name('create');
        Route::post('/nuevo', [PostulanteController::class, 'store'])->name('store');
        Route::put('/{id}', [PostulanteController::class, 'update'])->name('update');
        Route::delete('/{postulante}', [PostulanteController::class, 'destroy'])->name('destroy');
        Route::get('/{postulante}/cv', [PostulanteController::class, 'mostrarCV'])->name('cv.mostrar');
        Route::get('/{postulante}/cv/descargar', [PostulanteController::class, 'descargarCV'])->name('cv.descargar');
    });
    Route::get('/postulante_nuevo', [PostulanteController::class, 'create'])->name('postulante_nuevo');
    Route::post('/postulante_nuevo', [PostulanteController::class, 'store'])->name('postulante.store');
    Route::get('/busqueda', [PostulanteController::class, 'index'])->name('busqueda');
    Route::prefix('empresas')->name('empresas.')->group(function () {
        Route::get('/', [EmpresaController::class, 'index'])->name('index');
        Route::get('/nueva', [EmpresaController::class, 'create'])->name('create');
        Route::post('/nueva', [EmpresaController::class, 'store'])->name('store');
        Route::put('/{empresa}', [EmpresaController::class, 'update'])->name('update');
        Route::delete('/{empresa}', [EmpresaController::class, 'destroy'])->name('destroy');
    });
    Route::get('/empresa_nuevo', [EmpresaController::class, 'create'])->name('empresa_nuevo');
    Route::post('/empresa_nuevo', [EmpresaController::class, 'store'])->name('empresa.store');
    Route::get('/buscar_empresa', [EmpresaController::class, 'index'])->name('buscar_empresa');
    Route::put('/empresa/{empresa}', [EmpresaController::class, 'update'])->name('empresa.update');
    Route::prefix('informes')->name('informes.')->group(function () {
        Route::get('/', [InformeController::class, 'index'])->name('index');
        Route::get('/filtrar', [InformeController::class, 'filtrar'])->name('filtrar');
        Route::get('/pdf', [InformeController::class, 'pdf'])->name('pdf');
    });
    Route::prefix('actividades')->name('actividades.')->group(function () {
        Route::get('/', [ActividadController::class, 'index'])->name('index');
        Route::get('/nueva', [ActividadController::class, 'create'])->name('create');
        Route::post('/nueva', [ActividadController::class, 'store'])->name('store');
        Route::get('/reporte/pdf', [ActividadController::class, 'reportePdf'])->name('reporte.pdf');
        Route::patch('/{actividad}/completar', [ActividadController::class, 'completar'])->name('completar');
        Route::get('/{actividad}', [ActividadController::class, 'edit'])->name('edit');
        Route::put('/{actividad}', [ActividadController::class, 'update'])->name('update');
        Route::delete('/{actividad}', [ActividadController::class, 'destroy'])->name('destroy');
        Route::get('/{actividad}/pdf', [ActividadController::class, 'pdf'])->name('pdf');
    });
    Route::prefix('configuracion')->name('configuracion.')->group(function () {
        Route::get('/', [ConfiguracionController::class, 'index'])->name('index');
        Route::get('/rubros', [ConfiguracionController::class, 'rubrosIndex'])->name('rubros.index');
        Route::post('/rubros', [ConfiguracionController::class, 'rubrosStore'])->name('rubros.store');
        Route::put('/rubros/{rubro}', [ConfiguracionController::class, 'rubrosUpdate'])->name('rubros.update');
        Route::delete('/rubros/{rubro}', [ConfiguracionController::class, 'rubrosDestroy'])->name('rubros.destroy');
        Route::get('/carnets', [ConfiguracionController::class, 'carnetsIndex'])->name('carnets.index');
        Route::post('/carnets', [ConfiguracionController::class, 'carnetsStore'])->name('carnets.store');
        Route::put('/carnets/{carnet}', [ConfiguracionController::class, 'carnetsUpdate'])->name('carnets.update');
        Route::delete('/carnets/{carnet}', [ConfiguracionController::class, 'carnetsDestroy'])->name('carnets.destroy');
        Route::get('/localidades', [ConfiguracionController::class, 'localidadesIndex'])->name('localidades.index');
        Route::post('/localidades', [ConfiguracionController::class, 'localidadesStore'])->name('localidades.store');
        Route::put('/localidades/{localidad}', [ConfiguracionController::class, 'localidadesUpdate'])->name('localidades.update');
        Route::delete('/localidades/{localidad}', [ConfiguracionController::class, 'localidadesDestroy'])->name('localidades.destroy');
        Route::get('/exportar/postulantes', [ConfiguracionController::class, 'exportarPostulantes'])->name('exportar.postulantes');
        Route::get('/exportar/empresas', [ConfiguracionController::class, 'exportarEmpresas'])->name('exportar.empresas');
    });
    Route::get('/buscar', function (Request $request) {
        $query = $request->input('q');
        if (! $query) {
            return redirect()->route('index');
        } $postulantes = Postulante::where(function ($qBuilder) use ($query) {
            $qBuilder->where('nombre', 'like', "%{$query}%")->orWhere('apellido', 'like', "%{$query}%")->orWhere('dni', 'like', "%{$query}%")->orWhere('email', 'like', "%{$query}%")->orWhereRaw("CONCAT(nombre, ' ', apellido) LIKE ?", ["%{$query}%"])->orWhereRaw("CONCAT(apellido, ' ', nombre) LIKE ?", ["%{$query}%"]);
        })->limit(10)->get();
        $empresas = Empresa::where('razon_social', 'like', "%{$query}%")->orWhere('cuit', 'like', "%{$query}%")->limit(10)->get();

        return view('busqueda-rapida', compact('query', 'postulantes', 'empresas'));
    })->name('buscar');
    Route::fallback(function () {
        return redirect()->route('index')->with('error', 'Página no encontrada.');
    });
});
