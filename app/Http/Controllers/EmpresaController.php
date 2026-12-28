<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use Illuminate\Http\Request;
use App\Models\RRHH;
use Illuminate\Support\Facades\DB;

class EmpresaController extends Controller
{
    /**
     * Mostrar el listado de empresas (vista buscar_empresa).
     */
    public function index()
    {
        // Obtener todas las empresas (de la más reciente a la más antigua)
        $empresas = Empresa::with('rrhh')->latest()->get();

        // Retornar la vista de listado
        return view('buscar_empresa', compact('empresas'));
    }

    /**
     * Mostrar el formulario para crear una nueva empresa.
     */
    public function create()
    {
        return view('empresa_nuevo');
    }

    /**
     * Recibir datos del formulario y guardar la nueva empresa.
     */
    public function store(Request $request)
    {
        $messages = [
            'razon_social.required' => 'El campo razón social es obligatorio.',
            'cuit.required'         => 'El campo CUIT es obligatorio.',
            'cuit.unique'           => 'El CUIT ingresado ya se encuentra registrado en el sistema.',
            'rubro_empresa.required'=> 'El campo rubro de la empresa es obligatorio.',
            'email.email'           => 'El correo electrónico ingresado no tiene un formato válido.',
        ];

        $validated = $request->validate([
            'razon_social' => 'required|string|max:255',
            'cuit' => 'required|string|max:50|unique:empresas,cuit',
            'rubro_empresa' => 'required|string|max:255',
            'observacion' => 'nullable|string|max:500',
            // RRHH
            'contacto' => 'nullable|string|max:255',
            'telefono' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
        ], $messages);

        DB::transaction(function () use ($validated) {
            // 1. Crear empresa
            $empresa = Empresa::create([
                'razon_social' => $validated['razon_social'],
                'cuit' => $validated['cuit'],
                'rubro_empresa' => $validated['rubro_empresa'],
                'observacion' => $validated['observacion'] ?? null,
            ]);

            // 2. Crear RRHH asociado
            $empresa->rrhh()->create([
                'contacto' => $validated['contacto'] ?? null,
                'telefono' => $validated['telefono'] ?? null,
                'email' => $validated['email'] ?? null,
            ]);
        });

        // Redirigir al listado con mensaje de éxito
        return redirect()
            ->route('buscar_empresa')
            ->with('success', 'Empresa creada correctamente.');
    }

    public function edit(Empresa $empresa)
    {
        $empresa->load('rrhh'); 
        return view('buscar_empresa', compact('empresa'));
    }

    public function update(Request $request, Empresa $empresa)
    {
        $messages = [
            'razon_social.required' => 'El campo razón social es obligatorio.',
            'cuit.required'         => 'El campo CUIT es obligatorio.',
            'cuit.unique'           => 'El CUIT ingresado ya se encuentra registrado en el sistema.',
            'rubro_empresa.required'=> 'El campo rubro de la empresa es obligatorio.',
            'email.email'           => 'El correo electrónico ingresado no tiene un formato válido.',
        ];

        $validated = $request->validate([
            'razon_social' => 'required|string|max:255',
            'cuit' => 'required|string|max:50|unique:empresas,cuit,' . $empresa->id,
            'rubro_empresa' => 'required|string|max:255',
            'observacion' => 'nullable|string|max:500',
            'contacto' => 'nullable|string|max:255',
            'telefono' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
        ], $messages);

        $empresa->correo_verificado=null;
        $empresa->update([
            'razon_social' => $validated['razon_social'],
            'cuit' => $validated['cuit'],
            'rubro_empresa' => $validated['rubro_empresa'],
            'observacion' => $validated['observacion'] ?? null,
        ]);

        $empresa->rrhh()->updateOrCreate(
            ['empresa_id' => $empresa->id],
            [
                'contacto' => $validated['contacto'] ?? null,
                'telefono' => $validated['telefono'] ?? null,
                'email' => $validated['email'] ?? null,
            ]
        );

        return redirect()->route('buscar_empresa')->with('success', 'Empresa actualizada correctamente.');
    }

    /**
     * Eliminar una empresa
     */
    public function destroy(Empresa $empresa)
    {
        try {
            $empresa->delete();
            
            return redirect()
                ->route('buscar_empresa')
                ->with('success', 'Empresa eliminada correctamente.');
        } catch (\Exception $e) {
            return redirect()
                ->route('buscar_empresa')
                ->with('error', 'No se pudo eliminar. Revisá si la empresa tiene vacantes asociadas.');
        }
    }
}
