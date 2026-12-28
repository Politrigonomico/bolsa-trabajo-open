<?php
namespace Tests\Fixtures;
use App\Models\{Empresa, Postulante, Vacante, Actividad, Rubro};

class ComercialFixture
{
    public static function crear(): void
    {
        $rubro = Rubro::firstOrCreate(['rubro' => 'Rubro de prueba']);
        for ($i = 1; $i <= 2; $i++) {
            $empresa = Empresa::create(['razon_social' => "Empresa de prueba $i", 'cuit' => "0000000000$i", 'rubro_empresa' => 'Prueba']);
            Postulante::create(['nombre' => 'Persona', 'apellido' => "Prueba $i", 'dni' => 99000000 + $i, 'rubro_id' => $rubro->id, 'telefono' => '000', 'localidad' => 'Prueba', 'domicilio' => 'Domicilio de prueba', 'fecha_nacimiento' => '2000-01-01']);
            Vacante::create(['titulo' => "Vacante de prueba $i", 'empresa_id' => $empresa->id, 'rubro_id' => $rubro->id, 'localidad' => 'Prueba', 'cupos' => 1]);
            Actividad::create(['titulo' => "Actividad de prueba $i", 'fecha' => '2026-01-01', 'categoria' => 'Prueba', 'descripcion' => 'Actividad sintética']);
        }
    }
}
