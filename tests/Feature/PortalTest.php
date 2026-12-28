<?php
namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use App\Models\{User,Rubro,Postulante,Empresa};

class PortalTest extends TestCase
{
    use RefreshDatabase;
    protected function setUp():void
    {
        parent::setUp();
        Storage::fake('private');
        config(['security.bypass_working_hours'=>true]);
    }

    private function profile():Postulante
    {
        $r=Rubro::firstOrCreate(['rubro'=>'Comercio']);
        $this->post(route('portal.store'),['nombre'=>'Luz','apellido'=>'Mora','email'=>uniqid().'@example.invalid',
            'telefono'=>'0000','localidad'=>'Prueba','rubro_id'=>$r->id,'acepto'=>'on','compartir'=>1])
            ->assertRedirect(route('portal.listo'));
        return Postulante::latest('id')->firstOrFail();
    }

    public function test_both_permissions_required():void
    {
        $r=Rubro::create(['rubro'=>'Ventas']);
        $data=['nombre'=>'Ana','apellido'=>'Paz','email'=>'ana@example.invalid','telefono'=>'123','localidad'=>'Rosario','rubro_id'=>$r->id];
        foreach (['acepto','compartir'] as $permission) {
            $input=$data+['acepto'=>1,'compartir'=>1];
            unset($input[$permission]);
            $this->post(route('portal.store'),$input)->assertSessionHasErrors($permission);
            $this->post(route('portal.store'),[$permission=>0]+$input)->assertSessionHasErrors($permission);
        }
        $this->assertDatabaseCount('postulantes',0);
    }

    private function prepare():array
    {
        $p=$this->profile();
        $this->post(route('portal.empresa.store'),['cuit'=>'30-00000000-7','razon_social'=>'Ejemplo','email'=>'rrhh@example.invalid',
            'rubro_empresa'=>'Comercio','telefono'=>'000','contacto'=>'Ejemplo','acepto'=>'on'])->assertRedirect(route('portal.home'));
        $e=Empresa::firstOrFail();
        $this->actingAs(User::factory()->create(['activo'=>true,'rol'=>'operador']));
        $input=['empresa'=>$e->id,'ids'=>[$p->id],'asunto'=>'Asunto','mensaje'=>'Mensaje'];
        $this->post(route('envios.preview'),$input)->assertSessionHasErrors('ids');
        $this->post(route('envios.verify',$e),['email'=>$e->rrhh->email,'confirmado'=>'on'])->assertRedirect();
        $this->post(route('envios.preview'),$input)->assertOk();
        return [$e,$p,['token'=>session('envio.token'),'confirmado'=>'on','modo'=>'borrador']];
    }

    public function test_only_creating_session_can_download_temporarily():void
    {
        $this->get(route('portal.pdf'))->assertNotFound();
        $p=$this->profile();
        $this->assertNotNull($p->autoriza_cv);
        $this->get(route('portal.pdf'))->assertDownload('Curriculum.pdf');
        $this->get(route('postulantes.cv.mostrar',$p))->assertRedirect(route('login'));
        $this->travel(21)->minutes();
        $this->get(route('portal.pdf'))->assertNotFound();
        $this->profile();
        $this->flushSession();
        $this->get(route('portal.pdf'))->assertNotFound();
    }

    public function test_revocation_blocks_attachment():void
    {
        [$e,$p,$input]=$this->prepare();
        $this->post(route('envios.consent',$p),['confirmado'=>'on','autorizar'=>0])->assertRedirect();
        $this->post(route('envios.send'),$input)->assertSessionHasErrors('ids');
        $this->assertDatabaseCount('envios_cv',0);
    }

    public function test_changed_destination_blocks_attachment():void
    {
        [$e,$p,$input]=$this->prepare();
        $e->rrhh->update(['email'=>'otro@example.invalid']);
        $this->post(route('envios.send'),$input)->assertSessionHasErrors('ids');
        $this->assertDatabaseCount('envios_cv',0);
    }

    public function test_draft_requires_review_and_is_not_sent():void
    {
        [$e,$p,$input]=$this->prepare();
        $this->post(route('envios.send'),['modo'=>'correo']+$input)->assertForbidden();
        $response=$this->post(route('envios.send'),$input)->assertOk();
        $this->assertStringContainsString('application/pdf',$response->getContent());
        $this->assertDatabaseHas('envios_cv',['estado'=>'borrador']);
        $this->post(route('envios.send'),$input)->assertRedirect(route('envios'));
        $this->assertDatabaseCount('envios_cv',1);
    }

    public function test_mail_transport_with_two_attachments():void
    {
        [$e,$p,$input]=$this->prepare();
        $second=$this->profile();
        config(['mail.default'=>'smtp','mail.mailers.smtp.transport'=>'array','mail.from.address'=>'oficina@example.invalid']);
        $this->post(route('envios.preview'),['empresa'=>$e->id,'ids'=>[$p->id,$second->id],
            'asunto'=>'Prueba','mensaje'=>'Mensaje'])->assertOk();
        $this->post(route('envios.send'),['token'=>session('envio.token'),'confirmado'=>'on','modo'=>'correo'])->assertRedirect(route('envios'));
        $transport=app('mail.manager')->mailer('smtp')->getSymfonyTransport();
        $this->assertCount(1,$transport->messages());
        $this->assertCount(2,$transport->messages()->first()->getOriginalMessage()->getAttachments());
        $this->assertDatabaseHas('envios_cv',['estado'=>'aceptado por SMTP']);
    }
}
