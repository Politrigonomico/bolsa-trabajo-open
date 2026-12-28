<?php
namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdministracionInicialTest extends TestCase
{
    use RefreshDatabase;

    public function test_crea_administrador_con_contrasena_hash(): void
    {
        $password = Str::random(32);
        $this->artisan('sigel:admin')
            ->expectsQuestion('Nombre', 'Operador de prueba')
            ->expectsQuestion('Correo', 'admin@example.invalid')
            ->expectsQuestion('Contraseña', $password)
            ->expectsQuestion('Confirmar contraseña', $password)
            ->assertExitCode(0);
        $user = User::where('email', 'admin@example.invalid')->firstOrFail();
        $this->assertSame('admin', $user->rol);
        $this->assertTrue((bool) $user->activo);
        $this->assertTrue(Hash::check($password, $user->password));
    }

    public function test_logo_publico_solo_si_fue_configurado(): void
    {
        Storage::fake('private');
        config(['security.bypass_working_hours' => true]);
        $this->get(route('portal.logo'))->assertNotFound();
        Storage::disk('private')->put('marca/logo.png', 'synthetic');
        $this->get(route('portal.logo'))->assertOk()->assertHeader('Content-Type', 'image/png');
    }
}
