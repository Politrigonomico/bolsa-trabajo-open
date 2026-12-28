<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\PostulanteController;
use App\Http\Controllers\EmpresaController;
use App\Http\Controllers\InformeController;
use App\Http\Controllers\ConfiguracionController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ActividadController;

// ... (rest of imports)



Route::domain(config('municipio.gestion'))->get('/fuera-de-servicio', function () {
    return view('errors.offline');
})->name('offline');

// ============================================================================
// AUTENTICACIÓN
// ============================================================================
use App\Http\Controllers\{VacanteController,EquipoController,PortalController,EnvioController};

Route::domain(config('municipio.portal'))->prefix('empleo')->group(function(){
Route::view('/', 'portal.home')->name('portal.home');
Route::get('/logo', [\App\Http\Controllers\MarcaController::class, 'logo'])->name('portal.logo');
Route::view('/empresa','portal.empresa')->name('portal.empresa');
Route::post('/empresa',[PortalController::class,'empresa'])->middleware('throttle:8,60')->name('portal.empresa.store');
Route::get('/curriculum',[PortalController::class,'form'])->name('portal.cv');
Route::post('/curriculum',[PortalController::class,'store'])->middleware('throttle:8,60')->name('portal.store');
Route::get('/curriculum/listo',[PortalController::class,'listo'])->name('portal.listo');
Route::get('/curriculum/descargar',[PortalController::class,'listo'])->name('portal.pdf');
Route::post('/curriculum/finalizar',function(){
    session()->forget('cv_reciente');
    return redirect()->route('portal.home');
})->name('portal.fin');

});
Route::domain(config('municipio.gestion'))->group(function(){
Route::get('/',fn()=>redirect()->route('index'));
Route::prefix('admin')->group(function(){
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login')->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware(['auth',\App\Http\Middleware\Acceso::class])->group(function () {

    // ============================================================================
    // INICIO
    // ============================================================================
    Route::get('/', [IndexController::class, 'index'])->name('index');

    // ============================================================================
    // POSTULANTES
    // ============================================================================
    Route::prefix('postulantes')->name('postulantes.')->group(function () {
        Route::get('/',                          [PostulanteController::class, 'index'])->name('index');
        Route::get('/nuevo',                     [PostulanteController::class, 'create'])->name('create');
        Route::post('/nuevo',                    [PostulanteController::class, 'store'])->name('store');
        Route::put('/{id}',                      [PostulanteController::class, 'update'])->name('update');
        Route::delete('/{postulante}',           [PostulanteController::class, 'destroy'])->name('destroy');
        Route::get('/{postulante}/cv',           [PostulanteController::class, 'mostrarCV'])->name('cv.mostrar');
        Route::get('/{postulante}/cv/descargar', [PostulanteController::class, 'descargarCV'])->name('cv.descargar');
    });

    // Aliases legacy
    Route::get('/postulante_nuevo',  [PostulanteController::class, 'create'])->name('postulante_nuevo');
    Route::post('/postulante_nuevo', [PostulanteController::class, 'store'])->name('postulante.store');
    Route::get('/busqueda',          [PostulanteController::class, 'index'])->name('busqueda');

    // ============================================================================
    // EMPRESAS
    // ============================================================================
    Route::prefix('empresas')->name('empresas.')->group(function () {
        Route::get('/',             [EmpresaController::class, 'index'])->name('index');
        Route::get('/nueva',        [EmpresaController::class, 'create'])->name('create');
        Route::post('/nueva',       [EmpresaController::class, 'store'])->name('store');
        Route::put('/{empresa}',    [EmpresaController::class, 'update'])->name('update');
        Route::delete('/{empresa}', [EmpresaController::class, 'destroy'])->name('destroy');
    });

    // Aliases legacy
    Route::get('/empresa_nuevo',     [EmpresaController::class, 'create'])->name('empresa_nuevo');
    Route::post('/empresa_nuevo',    [EmpresaController::class, 'store'])->name('empresa.store');
    Route::get('/buscar_empresa',    [EmpresaController::class, 'index'])->name('buscar_empresa');
    Route::put('/empresa/{empresa}', [EmpresaController::class, 'update'])->name('empresa.update');

    // ============================================================================
    // INFORMES
    // ============================================================================
    Route::prefix('informes')->name('informes.')->group(function () {
        Route::get('/',        [InformeController::class, 'index'])->name('index');
        Route::get('/filtrar', [InformeController::class, 'filtrar'])->name('filtrar');
        Route::get('/pdf',     [InformeController::class, 'pdf'])->name('pdf');
    });

    // ============================================================================
    // ACTIVIDADES (Diario / Bitácora)
    // ============================================================================
    Route::prefix('actividades')->name('actividades.')->group(function () {
        Route::get('/',              [ActividadController::class, 'index'])->name('index');
        Route::get('/nueva',         [ActividadController::class, 'create'])->name('create');
        Route::post('/nueva',        [ActividadController::class, 'store'])->name('store');
        Route::get('/reporte/pdf',   [ActividadController::class, 'reportePdf'])->name('reporte.pdf');
        Route::patch('/{actividad}/completar', [ActividadController::class, 'completar'])->name('completar');
        Route::get('/{actividad}',   [ActividadController::class, 'edit'])->name('edit');
        Route::put('/{actividad}',   [ActividadController::class, 'update'])->name('update');
        Route::delete('/{actividad}', [ActividadController::class, 'destroy'])->name('destroy');
        Route::get('/{actividad}/pdf', [ActividadController::class, 'pdf'])->name('pdf');
    });

    // ============================================================================
    // CONFIGURACIÓN
    // ============================================================================
    Route::prefix('configuracion')->name('configuracion.')->group(function () {

        // Panel principal
        Route::get('/', [ConfiguracionController::class, 'index'])->name('index');

        // Rubros / Profesiones
        Route::get('/rubros',            [ConfiguracionController::class, 'rubrosIndex'])->name('rubros.index');
        Route::post('/rubros',           [ConfiguracionController::class, 'rubrosStore'])->name('rubros.store');
        Route::put('/rubros/{rubro}',    [ConfiguracionController::class, 'rubrosUpdate'])->name('rubros.update');
        Route::delete('/rubros/{rubro}', [ConfiguracionController::class, 'rubrosDestroy'])->name('rubros.destroy');

        // Carnets
        Route::get('/carnets',             [ConfiguracionController::class, 'carnetsIndex'])->name('carnets.index');
        Route::post('/carnets',            [ConfiguracionController::class, 'carnetsStore'])->name('carnets.store');
        Route::put('/carnets/{carnet}',    [ConfiguracionController::class, 'carnetsUpdate'])->name('carnets.update');
        Route::delete('/carnets/{carnet}', [ConfiguracionController::class, 'carnetsDestroy'])->name('carnets.destroy');

        // Localidades
        Route::get('/localidades',                [ConfiguracionController::class, 'localidadesIndex'])->name('localidades.index');
        Route::post('/localidades',               [ConfiguracionController::class, 'localidadesStore'])->name('localidades.store');
        Route::put('/localidades/{localidad}',    [ConfiguracionController::class, 'localidadesUpdate'])->name('localidades.update');
        Route::delete('/localidades/{localidad}', [ConfiguracionController::class, 'localidadesDestroy'])->name('localidades.destroy');

        // Exportar
        Route::get('/exportar/postulantes', [ConfiguracionController::class, 'exportarPostulantes'])->name('exportar.postulantes');
        Route::get('/exportar/empresas',    [ConfiguracionController::class, 'exportarEmpresas'])->name('exportar.empresas');
    });



    // ============================================================================
    // BÚSQUEDA RÁPIDA (sidebar)
    // ============================================================================
    Route::get('/buscar', function (\Illuminate\Http\Request $request) {
        $query = $request->input('q');
        
        if (!$query) {
            return redirect()->route('index');
        }

        /** @var \App\Models\Postulante $postulanteModel */
        $postulantes = \App\Models\Postulante::where(function($qBuilder) use ($query) {
            $qBuilder->where('nombre', 'like', "%{$query}%")
                ->orWhere('apellido', 'like', "%{$query}%")
                ->orWhere('dni', 'like', "%{$query}%")
                ->orWhere('email', 'like', "%{$query}%")
                ->orWhereRaw("CONCAT(nombre, ' ', apellido) LIKE ?", ["%{$query}%"])
                ->orWhereRaw("CONCAT(apellido, ' ', nombre) LIKE ?", ["%{$query}%"]);
        })
        ->limit(10)
        ->get();

        /** @var \App\Models\Empresa $empresaModel */
        $empresas = \App\Models\Empresa::where('razon_social', 'like', "%{$query}%")
            ->orWhere('cuit', 'like', "%{$query}%")
            ->limit(10)
            ->get();

        return view('busqueda-rapida', compact('query', 'postulantes', 'empresas'));
    })->name('buscar');

    // ============================================================================
    // FALLBACK
    // ============================================================================
    Route::fallback(function () {
        return redirect()->route('index')->with('error', 'Página no encontrada.');
    });
});
Route::middleware(['auth',\App\Http\Middleware\Acceso::class])->group(function () {
    Route::view('/identidad', 'identidad')->name('marca');
    Route::post('/identidad', [\App\Http\Controllers\MarcaController::class,'update'])->name('marca.update');
});



Route::middleware(['auth',\App\Http\Middleware\Acceso::class])->group(function(){
    Route::get('vacantes',[VacanteController::class,'index'])->name('vacantes.index');
    Route::get('vacantes/nueva',[VacanteController::class,'form'])->name('vacantes.create');
    Route::get('vacantes/{vacante}',[VacanteController::class,'show'])->name('vacantes.show');
    Route::get('vacantes/{vacante}/editar',[VacanteController::class,'form'])->name('vacantes.edit');
    Route::post('vacantes/{vacante?}',[VacanteController::class,'save'])->name('vacantes.save');
    Route::post('vacantes/{vacante}/estado',[VacanteController::class,'status'])->name('vacantes.status');
    Route::post('vacantes/{vacante}/movimiento',[VacanteController::class,'move'])->name('vacantes.move');
    Route::get('equipo',[EquipoController::class,'index'])->name('equipo');
    Route::post('equipo/{usuario?}',[EquipoController::class,'save'])->name('equipo.save');
    Route::get('auditoria',[EquipoController::class,'audit'])->name('auditoria');
});

Route::middleware(['auth',\App\Http\Middleware\Acceso::class])->group(function(){
    Route::get('envios',[EnvioController::class,'index'])->name('envios');
    Route::post('envios/empresa/{empresa}',[EnvioController::class,'verify'])->name('envios.verify');
    Route::post('envios/permiso/{postulante}',[EnvioController::class,'consent'])->name('envios.consent');
    Route::post('envios/revisar',[EnvioController::class,'preview'])->name('envios.preview');
    Route::post('envios/confirmar',[EnvioController::class,'send'])->middleware('throttle:20,10')->name('envios.send');
});
});

});
