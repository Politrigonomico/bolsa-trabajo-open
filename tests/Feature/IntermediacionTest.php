<?php
namespace Tests\Feature;
require_once __DIR__.'/../Fixtures/ComercialFixture.php';

use Tests\TestCase;
use App\Models\{User,Empresa,Postulante,Rubro,Vacante};
use Illuminate\Support\Facades\DB;

class IntermediacionTest extends TestCase
{
    use \Illuminate\Foundation\Testing\RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['security.bypass_working_hours'=>true]);
        $this->actingAs(User::factory()->create(['rol'=>'admin','activo'=>true]));
        foreach(['Construcción','Educación','Salud','Tecnología'] as $r) Rubro::create(['rubro'=>$r]);
        \Tests\Fixtures\ComercialFixture::crear();
    }

    public function test_roles(): void
    {
        $password = \Illuminate\Support\Str::random(32);
        $data=['name'=>'prueba_temporal','email'=>'test-nexo@example.invalid','rol'=>'consulta','activo'=>1,
            'password'=>$password,'password_confirmation'=>$password];
        $this->post(route('equipo.save'),$data)->assertStatus(302)->assertSessionHasNoErrors();
        $user=User::whereName($data['name'])->firstOrFail();
        $this->actingAs($user);
        $this->get(route('index'))->assertOk()->assertDontSee('Últimos postulantes');
        $this->get(route('vacantes.index'))->assertOk();
        $this->get(route('vacantes.show',1))->assertForbidden();
        $this->get(route('postulantes.cv.mostrar',1))->assertForbidden();
        $this->get(route('postulantes.cv.descargar',1))->assertForbidden();
        $this->post(route('vacantes.save'),[])->assertForbidden();
        $user->rol='operador';
        $this->get(route('vacantes.show',1))->assertOk();
        $this->get(route('equipo'))->assertForbidden();
        $this->get(route('configuracion.exportar.postulantes'))->assertForbidden();
        $this->delete(route('postulantes.destroy',1))->assertForbidden();
        $user->activo=false;
        $this->get(route('index'))->assertRedirect(route('login'));
    }

    public function test_flujo(): void
    {
        $data=['titulo'=>'Prueba temporal','empresa_id'=>Empresa::first()->id,'rubro_id'=>Rubro::first()->id,
            'localidad'=>'Demo','cupos'=>1];
        $this->post(route('vacantes.save'),$data)->assertStatus(302)->assertSessionHasNoErrors();
        $v=Vacante::whereTitulo($data['titulo'])->firstOrFail();
        $move=fn($id,$from,$to)=>$this->post(route('vacantes.move',$v),['postulante_id'=>$id,'estado'=>$to,'anterior'=>$from]);
        $move(1,'nuevo','seleccion')->assertSessionHasNoErrors();
        $move(1,'seleccion','derivado')->assertSessionHasNoErrors();
        $move(1,'derivado','entrevista')->assertSessionHasNoErrors();
        $move(1,'entrevista','contratado')->assertSessionHasNoErrors();
        $move(2,'nuevo','seleccion')->assertSessionHasNoErrors();
        $move(2,'seleccion','contratado')->assertSessionHasErrors('vacante');
        $this->post(route('vacantes.status',$v),['cerrada'=>1])->assertRedirect();
        $move(2,'seleccion','derivado')->assertSessionHasErrors('vacante');
        $this->assertEquals(1,$v->candidaturas()->whereEstado('contratado')->count());
        $this->assertDatabaseHas('auditoria',['accion'=>'vacantes.move']);
        $this->assertEquals(5,DB::table('movimientos')->whereIn('candidatura_id',$v->candidaturas()->select('id'))->count());
    }
}

