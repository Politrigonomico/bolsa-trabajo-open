<?php
namespace Tests\Feature;

use Tests\TestCase;
use App\Models\{User,Rubro,Postulante,Localidad};
use Illuminate\Foundation\Testing\RefreshDatabase;

class BusquedaTest extends TestCase
{
    use RefreshDatabase;
    public function test_edicion_sin_estado_civil_y_foto_en_color():void
    {
        config(['security.bypass_working_hours'=>true]);
        $disk=\Illuminate\Support\Facades\Storage::fake('private');
        $this->actingAs(User::factory()->create(['activo'=>true,'rol'=>'admin']));
        $r=Rubro::create(['rubro'=>'Ventas']);
        $p=Postulante::create(['nombre'=>'Ana','apellido'=>'Paz','rubro_id'=>$r->id,'foto'=>'color.png','cv_pdf'=>'cv_bn_anterior.pdf']);
        $disk->put('cvs/cv_bn_anterior.pdf','anterior');
        $img=imagecreatetruecolor(50,50);
        imagefill($img,0,0,imagecolorallocate($img,230,40,30));
        ob_start();
        imagepng($img);
        $disk->put('fotos/color.png',ob_get_clean());
        $html=$this->get(route('busqueda'))->assertOk()->getContent();
        $this->assertMatchesRegularExpression('/<select name="estado_civil"[^>]*>/',$html);
        $this->assertDoesNotMatchRegularExpression('/<select name="estado_civil"[^>]*required/',$html);
        $this->get(route('postulantes.cv.mostrar',$p))->assertOk();
        $p->refresh();
        $this->assertNotSame('cv_bn_anterior.pdf',$p->cv_pdf);
        $this->put(route('postulantes.update',$p),['nombre'=>'Ana María','apellido'=>'Paz','rubro_id'=>$r->id,'estado_civil'=>''])->assertSessionHasNoErrors()->assertRedirect();
        $this->assertDatabaseHas('postulantes',['nombre'=>'Ana María','estado_civil'=>null]);
        $html=view('pdf.cv',['postulante'=>$p->refresh()])->render();
        preg_match('/data:image\/jpeg;base64,([^"]+)/',$html,$match);
        $rgb=imagecolorat(imagecreatefromstring(base64_decode($match[1])),100,100);
        $this->assertGreaterThan(140,($rgb>>16)-($rgb&255));
    }
    public function test_directorio():void
    {
        config(['security.bypass_working_hours'=>true]);
        $this->actingAs(User::factory()->create(['activo'=>true,'rol'=>'admin']));
        $r=Rubro::create(['rubro'=>'Ventas']);
        $extra=Rubro::create(['rubro'=>'Soporte']);
        Localidad::create(['nombre'=>'Arroyo Seco','provincia'=>'Santa Fe','codigo_postal'=>'2128']);
        foreach(range(1,18) as $i){
            $p=Postulante::create(['nombre'=>'Luz','apellido'=>"Perez $i",'rubro_id'=>$r->id,'telefono'=>'23456',
                'localidad'=>$i===1?'Arroyo Seco':'Rosario','fecha_nacimiento'=>'1993-05-11','experiencia_laboral'=>'Excel']);
            if($i===1){
                $p->autoriza_cv=now();
                $p->save();
                $p->rubros()->attach($extra);
            }
        }
        $this->get(route('busqueda'))->assertOk()->assertSee('18 resultados')->assertSee('page=2',false);
        foreach([['localidad'=>'2128'],['rubro_id'=>$extra->id],['q'=>'Excel soporte Luz'],['q'=>'Perez Luz 23456','localidad'=>'Arroyo']] as $filters){
            $this->get(route('busqueda',$filters))->assertOk()->assertSee('1 resultado')->assertSee('Arroyo Seco')->assertDontSee('Perez 2');
        }
        $this->get(route('busqueda',['permiso'=>0]))->assertOk()->assertSee('18 resultados')->assertDontSee('Sin autorización')->assertDontSee('name="permiso"',false);
        $this->get(route('envios'))->assertOk()->assertSee('Perez 1, Luz')->assertDontSee('Perez 2, Luz');
        $this->post(route('postulante.store'),[])->assertSessionHasErrors('consentimiento');
        $this->get(route('busqueda',['edad_min'=>40,'edad_max'=>20]))->assertSessionHasErrors('edad_max');
    }
}


