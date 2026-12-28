<?php

namespace App\Http\Controllers;

use App\Jobs\GenerarCvPdf;
use App\Models\Carnet;
use App\Models\Localidad;
use App\Models\Postulante;
use App\Models\Rubro;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PostulanteController extends Controller
{
    public function index(Request $request)
    {
        $rubros = Rubro::orderBy('rubro', 'asc')->get();
        $carnets = Carnet::orderBy('tipo_carnet', 'asc')->get();
        $localidades = Localidad::orderBy('nombre', 'asc')->get();
        $query = Postulante::with(['rubro', 'rubros', 'carnets']);
        if ($request->filled('nombre') || $request->filled('apellido')) {
            $nombre = trim((string) $request->input('nombre'));
            $apellido = trim((string) $request->input('apellido'));
            $query->where(function ($q) use ($nombre, $apellido) {
                if ($nombre && $apellido) {
                    $q->where(function ($sub) use ($nombre, $apellido) {
                        $sub->where('nombre', 'like', "%{$nombre}%")->where('apellido', 'like', "%{$apellido}%");
                    })->orWhereRaw("CONCAT(nombre, ' ', apellido) LIKE ?", ["%{$nombre} {$apellido}%"])->orWhereRaw("CONCAT(apellido, ' ', nombre) LIKE ?", ["%{$nombre} {$apellido}%"]);
                } elseif ($nombre) {
                    $q->where('nombre', 'like', "%{$nombre}%")->orWhere('apellido', 'like', "%{$nombre}%")->orWhere('dni', 'like', "%{$nombre}%")->orWhereRaw("CONCAT(nombre, ' ', apellido) LIKE ?", ["%{$nombre}%"])->orWhereRaw("CONCAT(apellido, ' ', nombre) LIKE ?", ["%{$nombre}%"]);
                } elseif ($apellido) {
                    $q->where('apellido', 'like', "%{$apellido}%")->orWhere('nombre', 'like', "%{$apellido}%")->orWhere('dni', 'like', "%{$apellido}%")->orWhereRaw("CONCAT(nombre, ' ', apellido) LIKE ?", ["%{$apellido}%"])->orWhereRaw("CONCAT(apellido, ' ', nombre) LIKE ?", ["%{$apellido}%"]);
                }
            });
        } if ($request->filled('rubro_id')) {
            $rubroId = $request->rubro_id;
            $query->where(function ($q) use ($rubroId) {
                $q->where('rubro_id', $rubroId)->orWhereHas('rubros', function ($sq) use ($rubroId) {
                    $sq->where('rubros.id', $rubroId);
                });
            });
        } if ($request->filled('sexo')) {
            $query->where('sexo', $request->sexo);
        } if ($request->filled('localidad')) {
            $query->where('localidad', 'like', '%'.$request->localidad.'%');
        } $edadMin = $request->input('edad_min');
        $edadMax = $request->input('edad_max');
        $tieneMin = is_numeric($edadMin) && $edadMin !== '';
        $tieneMax = is_numeric($edadMax) && $edadMax !== '';
        if ($tieneMin && $tieneMax) {
            $query->whereBetween('fecha_nacimiento', [Carbon::now()->subYears((int) $edadMax + 1)->addDay()->startOfDay(), Carbon::now()->subYears((int) $edadMin)->endOfDay()]);
        } elseif ($tieneMin) {
            $query->where('fecha_nacimiento', '<=', Carbon::now()->subYears((int) $edadMin)->endOfDay());
        } elseif ($tieneMax) {
            $query->where('fecha_nacimiento', '>=', Carbon::now()->subYears((int) $edadMax + 1)->addDay()->startOfDay());
        } $carnetsFiltro = array_filter((array) $request->input('carnets', []));
        foreach ($carnetsFiltro as $carnetId) {
            $query->whereHas('carnets', function ($q) use ($carnetId) {
                $q->where('carnets.id', $carnetId);
            });
        } if ($request->filled('certificado_check')) {
            $query->where('certificado_check', $request->certificado_check);
        } if ($request->filled('movilidad_propia')) {
            $query->where('movilidad_propia', $request->movilidad_propia);
        } if ($request->filled('nivel_educativo')) {
            switch ($request->nivel_educativo) {
                case 'primaria': $query->where('estudios_primaria', true);
                    break;
                case 'secundaria': $query->where('estudios_secundaria', true);
                    break;
                case 'terciario': $query->where('estudios_terciario', true);
                    break;
                case 'universidad': $query->where('estudios_universidad', true);
                    break;
                case 'cursando': $query->where(function ($q) {
                    $q->where('cursando_primaria', true)->orWhere('cursando_secundaria', true)->orWhere('cursando_terciario', true)->orWhere('cursando_universidad', true);
                });
                    break;
            }
        } $postulantes = $query->orderBy('apellido')->get();

        return view('busqueda', compact('postulantes', 'rubros', 'carnets', 'localidades'));
    }

    public function create()
    {
        $rubros = Rubro::orderBy('rubro', 'asc')->get();
        $carnets = Carnet::orderBy('tipo_carnet', 'asc')->get();
        $localidades = Localidad::orderBy('nombre', 'asc')->get();

        return view('postulante_nuevo', compact('rubros', 'carnets', 'localidades'));
    }

    public function store(Request $request)
    {
        if ($request->filled('rubro') && ! $request->filled('rubro_id')) {
            $rubroTexto = trim($request->input('rubro'));
            $rubroBD = Rubro::firstOrCreate(['rubro' => $rubroTexto]);
            $request->merge(['rubro_id' => $rubroBD->id]);
        } if ($request->has('rubros_adicionales') && is_array($request->rubros_adicionales)) {
            $rubrosValidos = [];
            foreach ($request->rubros_adicionales as $item) {
                if (empty(trim($item))) {
                    continue;
                } if (is_numeric($item)) {
                    $rubrosValidos[] = (int) $item;
                } else {
                    $rubroBD = Rubro::firstOrCreate(['rubro' => trim($item)]);
                    $rubrosValidos[] = $rubroBD->id;
                }
            } $request->merge(['rubros_adicionales' => array_values($rubrosValidos)]);
        } $messages = ['nombre.required' => 'El campo nombre es obligatorio.', 'apellido.required' => 'El campo apellido es obligatorio.', 'dni.unique' => 'El DNI ingresado ya se encuentra registrado en el sistema.', 'dni.integer' => 'El DNI debe ser un número entero sin puntos ni espacios.', 'email.email' => 'El correo electrónico ingresado no tiene un formato válido.', 'email.unique' => 'El correo electrónico ingresado ya se encuentra registrado en el sistema.', 'rubro_id.required' => 'Debe seleccionar o indicar una profesión principal.', 'rubro_id.exists' => 'La profesión seleccionada no es válida.', 'fecha_nacimiento.date' => 'La fecha de nacimiento ingresada no es válida.', 'foto.image' => 'El archivo cargado como foto debe ser una imagen.', 'foto.mimes' => 'La foto debe estar en formato JPEG, PNG, JPG o GIF.', 'foto.max' => 'La foto no debe superar los 2 MB de tamaño.'];
        $validated = $request->validate(['nombre' => 'required|string|max:250', 'apellido' => 'required|string|max:250', 'dni' => 'nullable|integer|unique:postulantes,dni', 'telefono' => 'nullable|string|max:20', 'email' => 'nullable|email|max:250|unique:postulantes', 'domicilio' => 'nullable|string|max:250', 'localidad' => 'nullable|string|max:250', 'fecha_nacimiento' => 'nullable|date', 'estado_civil' => 'nullable|string|max:50', 'rubro_id' => 'required|exists:rubros,id', 'experiencia_laboral' => 'nullable|string|max:1000', 'estudios_cursados' => 'nullable|string|max:1000', 'estudios_primaria' => 'nullable|boolean', 'estudios_secundaria' => 'nullable|boolean', 'estudios_terciario' => 'nullable|boolean', 'estudios_universidad' => 'nullable|boolean', 'cursando_primaria' => 'nullable|boolean', 'cursando_secundaria' => 'nullable|boolean', 'cursando_terciario' => 'nullable|boolean', 'cursando_universidad' => 'nullable|boolean', 'certificado_check' => 'nullable|boolean', 'carnet_check' => 'nullable|boolean', 'tipo_carnet' => 'nullable|string|max:50', 'movilidad_propia' => 'nullable|boolean', 'sexo' => 'nullable|string|max:10', 'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', 'rubros_adicionales' => 'nullable|array', 'rubros_adicionales.*' => 'exists:rubros,id', 'carnets' => 'nullable|array', 'carnets.*' => 'exists:carnets,id'], $messages);
        $postulanteData = ['nombre' => $validated['nombre'], 'apellido' => $validated['apellido'], 'dni' => $validated['dni'] ?? null, 'telefono' => $validated['telefono'] ?? null, 'email' => $validated['email'] ?? null, 'domicilio' => $validated['domicilio'] ?? null, 'localidad' => $validated['localidad'] ?? null, 'rubro_id' => $validated['rubro_id'], 'fecha_nacimiento' => $validated['fecha_nacimiento'] ?? null, 'estado_civil' => $validated['estado_civil'] ?? null, 'experiencia_laboral' => $validated['experiencia_laboral'] ?? null, 'estudios_cursados' => $validated['estudios_cursados'] ?? null, 'sexo' => $validated['sexo'] ?? null, 'certificado_check' => $request->boolean('certificado_check') ? 1 : 0, 'carnet_check' => $request->boolean('carnet_check') ? 1 : 0, 'movilidad_propia' => $request->boolean('movilidad_propia') ? 1 : 0];
        $estPrimaria = $request->boolean('estudios_primaria') ? 1 : 0;
        $estSecundaria = $request->boolean('estudios_secundaria') ? 1 : 0;
        $estTerciario = $request->boolean('estudios_terciario') ? 1 : 0;
        $estUniversidad = $request->boolean('estudios_universidad') ? 1 : 0;
        $curPrimaria = $request->boolean('cursando_primaria') ? 1 : 0;
        $curSecundaria = $request->boolean('cursando_secundaria') ? 1 : 0;
        $curTerciario = $request->boolean('cursando_terciario') ? 1 : 0;
        $curUniversidad = $request->boolean('cursando_universidad') ? 1 : 0;
        if ($estUniversidad || $curUniversidad || $estTerciario || $curTerciario) {
            $estSecundaria = 1;
            $estPrimaria = 1;
        } elseif ($estSecundaria || $curSecundaria) {
            $estPrimaria = 1;
        } $postulanteData['estudios_primaria'] = $estPrimaria;
        $postulanteData['estudios_secundaria'] = $estSecundaria;
        $postulanteData['estudios_terciario'] = $estTerciario;
        $postulanteData['estudios_universidad'] = $estUniversidad;
        $postulanteData['cursando_primaria'] = $curPrimaria;
        $postulanteData['cursando_secundaria'] = $curSecundaria;
        $postulanteData['cursando_terciario'] = $curTerciario;
        $postulanteData['cursando_universidad'] = $curUniversidad;
        $postulante = Postulante::create($postulanteData);
        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $nombreFoto = 'foto_'.$postulante->id.'_'.time().'.'.$foto->getClientOriginalExtension();
            $foto->storeAs('fotos', $nombreFoto, 'private');
            $postulante->foto = $nombreFoto;
            $postulante->save();
        } if ($request->has('carnets')) {
            $postulante->carnets()->sync($request->input('carnets'));
        } $rubrosIds = [(int) $postulante->rubro_id];
        foreach ($request->input('rubros_adicionales', []) as $rubroId) {
            $rubroId = (int) $rubroId;
            if ($rubroId && ! in_array($rubroId, $rubrosIds)) {
                $rubrosIds[] = $rubroId;
            }
        } $postulante->rubros()->sync($rubrosIds);
        GenerarCvPdf::dispatchSync($postulante);

        return redirect()->route('busqueda')->with('success', 'Postulante creado correctamente.');
    }

    public function edit(Postulante $postulante)
    {
        $rubros = Rubro::all();
        $carnets = Carnet::all();
        $localidades = Localidad::all();

        return view('busqueda', compact('postulante', 'rubros', 'carnets', 'localidades'));
    }

    public function update(Request $request, int $id)
    {
        $postulante = Postulante::findOrFail($id);
        if ($request->filled('rubro') && ! $request->filled('rubro_id')) {
            $rubroTexto = trim($request->input('rubro'));
            $rubroBD = Rubro::firstOrCreate(['rubro' => $rubroTexto]);
            $request->merge(['rubro_id' => $rubroBD->id]);
        } if ($request->has('rubros_adicionales') && is_array($request->rubros_adicionales)) {
            $rubrosValidos = [];
            foreach ($request->rubros_adicionales as $item) {
                if (empty(trim($item))) {
                    continue;
                } if (is_numeric($item)) {
                    $rubrosValidos[] = (int) $item;
                } else {
                    $rubroBD = Rubro::firstOrCreate(['rubro' => trim($item)]);
                    $rubrosValidos[] = $rubroBD->id;
                }
            } $request->merge(['rubros_adicionales' => array_values($rubrosValidos)]);
        } $messages = ['nombre.required' => 'El campo nombre es obligatorio.', 'apellido.required' => 'El campo apellido es obligatorio.', 'dni.unique' => 'El DNI ingresado ya se encuentra registrado en el sistema.', 'dni.integer' => 'El DNI debe ser un número entero sin puntos ni espacios.', 'email.email' => 'El correo electrónico ingresado no tiene un formato válido.', 'email.unique' => 'El correo electrónico ingresado ya se encuentra registrado en el sistema.', 'rubro_id.required' => 'Debe seleccionar una profesión principal.', 'rubro_id.exists' => 'La profesión seleccionada no es válida.', 'fecha_nacimiento.date' => 'La fecha de nacimiento ingresada no es válida.', 'foto.image' => 'El archivo cargado como foto debe ser una imagen.', 'foto.mimes' => 'La foto debe estar en formato JPEG, PNG, JPG o GIF.', 'foto.max' => 'La foto no debe superar los 2 MB de tamaño.'];
        $validated = $request->validate(['nombre' => 'required|string|max:250', 'apellido' => 'required|string|max:250', 'dni' => 'nullable|integer|unique:postulantes,dni,'.$postulante->id, 'fecha_nacimiento' => 'nullable|date', 'telefono' => 'nullable|string|max:20', 'email' => 'nullable|email|max:250|unique:postulantes,email,'.$postulante->id, 'domicilio' => 'nullable|string|max:250', 'localidad' => 'nullable|string|max:250', 'estado_civil' => 'nullable|string|max:50', 'sexo' => 'nullable|string|max:10', 'rubro_id' => 'required|exists:rubros,id', 'experiencia_laboral' => 'nullable|string|max:1000', 'estudios_cursados' => 'nullable|string|max:1000', 'certificado_check' => 'nullable|boolean', 'carnet_check' => 'nullable|boolean', 'movilidad_propia' => 'nullable|boolean', 'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', 'carnets' => 'nullable|array', 'carnets.*' => 'exists:carnets,id', 'rubros_adicionales' => 'nullable|array', 'rubros_adicionales.*' => 'exists:rubros,id'], $messages);
        $postulante->nombre = $validated['nombre'];
        $postulante->apellido = $validated['apellido'];
        $postulante->dni = $validated['dni'] ?? null;
        $postulante->fecha_nacimiento = $validated['fecha_nacimiento'] ?? null;
        $postulante->telefono = $validated['telefono'] ?? null;
        $postulante->email = $validated['email'] ?? null;
        $postulante->domicilio = $validated['domicilio'] ?? null;
        $postulante->localidad = $validated['localidad'] ?? null;
        $postulante->estado_civil = $validated['estado_civil'] ?? null;
        $postulante->sexo = $validated['sexo'] ?? null;
        $postulante->rubro_id = $validated['rubro_id'];
        $postulante->experiencia_laboral = $validated['experiencia_laboral'] ?? null;
        $postulante->estudios_cursados = $validated['estudios_cursados'] ?? null;
        $postulante->certificado_check = $request->boolean('certificado_check') ? 1 : 0;
        $postulante->carnet_check = $request->boolean('carnet_check') ? 1 : 0;
        $postulante->movilidad_propia = $request->boolean('movilidad_propia') ? 1 : 0;
        $estPrimaria = $request->boolean('estudios_primaria') ? 1 : 0;
        $estSecundaria = $request->boolean('estudios_secundaria') ? 1 : 0;
        $estTerciario = $request->boolean('estudios_terciario') ? 1 : 0;
        $estUniversidad = $request->boolean('estudios_universidad') ? 1 : 0;
        $curPrimaria = $request->boolean('cursando_primaria') ? 1 : 0;
        $curSecundaria = $request->boolean('cursando_secundaria') ? 1 : 0;
        $curTerciario = $request->boolean('cursando_terciario') ? 1 : 0;
        $curUniversidad = $request->boolean('cursando_universidad') ? 1 : 0;
        if ($estUniversidad || $curUniversidad || $estTerciario || $curTerciario) {
            $estSecundaria = 1;
            $estPrimaria = 1;
        } elseif ($estSecundaria || $curSecundaria) {
            $estPrimaria = 1;
        } $postulante->estudios_primaria = $estPrimaria;
        $postulante->estudios_secundaria = $estSecundaria;
        $postulante->estudios_terciario = $estTerciario;
        $postulante->estudios_universidad = $estUniversidad;
        $postulante->cursando_primaria = $curPrimaria;
        $postulante->cursando_secundaria = $curSecundaria;
        $postulante->cursando_terciario = $curTerciario;
        $postulante->cursando_universidad = $curUniversidad;
        if ($request->hasFile('foto')) {
            if ($postulante->foto) {
                Storage::disk('private')->delete('fotos/'.$postulante->foto);
            } $foto = $request->file('foto');
            $nombreFoto = 'foto_'.$postulante->id.'_'.time().'.'.$foto->getClientOriginalExtension();
            $foto->storeAs('fotos', $nombreFoto, 'private');
            $postulante->foto = $nombreFoto;
        } $oldRubroId = (int) $postulante->getOriginal('rubro_id');
        $postulante->save();
        $postulante->carnets()->sync($request->input('carnets', []));
        $newRubroId = (int) $postulante->rubro_id;
        $rubrosIds = [$newRubroId];
        if ($oldRubroId && $oldRubroId !== $newRubroId) {
            $rubrosIds[] = $oldRubroId;
        } foreach ($request->input('rubros_adicionales', []) as $rubroId) {
            $rubroId = (int) $rubroId;
            if ($rubroId && ! in_array($rubroId, $rubrosIds)) {
                $rubrosIds[] = $rubroId;
            }
        } $postulante->rubros()->sync($rubrosIds);
        GenerarCvPdf::dispatchSync($postulante);

        return redirect()->route('busqueda')->with('success', 'Postulante actualizado correctamente.');
    }

    public function destroy(int $id)
    {
        $postulante = Postulante::findOrFail($id);
        if ($postulante->cv_pdf) {
            Storage::disk('private')->delete("cvs/{$postulante->cv_pdf}");
        } if ($postulante->foto) {
            Storage::disk('private')->delete("fotos/{$postulante->foto}");
        } $postulante->carnets()->detach();
        $postulante->rubros()->detach();
        $postulante->delete();

        return redirect()->route('busqueda')->with('success', 'Postulante eliminado correctamente.');
    }

    public function mostrarCV(int $id)
    {
        $postulante = Postulante::with(['rubro', 'rubros', 'carnets'])->findOrFail($id);
        if (! $postulante->cv_pdf || ! Storage::disk('private')->exists("cvs/{$postulante->cv_pdf}")) {
            GenerarCvPdf::dispatchSync($postulante);
            $postulante->refresh();
        }

        return response()->file(Storage::disk('private')->path("cvs/{$postulante->cv_pdf}"), ['Cache-Control' => 'private, no-store']);
    }

    public function descargarCV(int $id)
    {
        $postulante = Postulante::findOrFail($id);
        if (! $postulante->cv_pdf || ! Storage::disk('private')->exists("cvs/{$postulante->cv_pdf}")) {
            GenerarCvPdf::dispatchSync($postulante);
            $postulante->refresh();
        }

        return response()->download(Storage::disk('private')->path("cvs/{$postulante->cv_pdf}"), "CV_{$postulante->nombre}_{$postulante->apellido}.pdf", ['Cache-Control' => 'private, no-store']);
    }
}
