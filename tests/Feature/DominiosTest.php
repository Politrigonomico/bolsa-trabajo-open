<?php
namespace Tests\Feature;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DominiosTest extends TestCase
{
    use RefreshDatabase;
    public function test_los_sitios_separan_las_rutas_y_las_cookies(): void
    {
        config(['security.bypass_working_hours'=>true]);
        $portal='http://'.config('municipio.portal');
        $gestion='http://'.config('municipio.gestion');
        $this->get($portal.'/empleo')->assertOk()->assertDontSee($gestion)->assertCookie('portal_'.config('municipio.cookie'));
        $this->get($portal.'/admin')->assertNotFound();
        $this->get($portal.'/admin/login')->assertNotFound();
        $this->get($gestion.'/empleo')->assertNotFound();
    }

    public function test_login_de_gestion_tiene_cookie_propia(): void
    {
        config(['security.bypass_working_hours'=>true]);
        $gestion='http://'.config('municipio.gestion');
        $this->get($gestion.'/admin')->assertRedirect($gestion.'/admin/login');
        $this->get($gestion.'/admin/login')->assertOk()->assertCookie('gestion_'.config('municipio.cookie'));
        $this->get('http://otro.localhost/empleo')->assertNotFound();
    }
}
