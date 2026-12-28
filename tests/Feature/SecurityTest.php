<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\SpreadsheetCsv;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SecurityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['security.bypass_working_hours' => true]);
    }

    public function test_anonymous_visitors_cannot_access_personal_data(): void
    {
        foreach (['/admin/postulantes', '/admin/configuracion', '/admin/configuracion/exportar/postulantes', '/admin/configuracion/exportar/empresas', '/admin/postulantes/1/cv', '/admin/postulantes/1/cv/descargar'] as $path) {
            $this->get($path)->assertRedirect('/admin/login');
        }
    }

    public function test_login_is_limited_per_account_and_expires(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/admin/login', ['name' => 'synthetic', 'password' => 'incorrect'])->assertSessionHasErrors('name');
        }
        $this->post('/admin/login', ['name' => 'SYNTHETIC', 'password' => 'incorrect'])->assertStatus(429);
        $this->travel(61)->seconds();
        $this->post('/admin/login', ['name' => 'synthetic', 'password' => 'incorrect'])->assertStatus(302);
    }

    public function test_distributed_accounts_are_limited_per_ip(): void
    {
        for ($i = 0; $i < 30; $i++) {
            $this->post('/admin/login', ['name' => 'synthetic'.$i, 'password' => 'incorrect'])->assertStatus(302);
        }
        $this->post('/admin/login', ['name' => 'another', 'password' => 'incorrect'])->assertStatus(429);
    }

    public function test_login_and_logout(): void
    {
        $user = User::factory()->create(['name' => 'synthetic', 'password' => bcrypt('test-password')]);
        $this->post('/admin/login', ['name' => 'synthetic', 'password' => 'test-password'])->assertRedirect('/admin');
        $this->assertAuthenticatedAs($user);
        $this->post('/admin/logout')->assertRedirect('/admin/login');
        $this->assertGuest();
    }

    public function test_csv_neutralizes_formulas_and_preserves_typed_numbers(): void
    {
        foreach (['=1+1', '+1+1', '-1+1', '@SUM(A1)', "\t=1+1", "\u{200B}=1+1", '＝1+1'] as $value) {
            $this->assertSame(["'".$value], SpreadsheetCsv::row([$value]));
        }
        $this->assertSame([-12, 'Normal', '123'], SpreadsheetCsv::row([-12, 'Normal', '123']));
    }

    public function test_authorized_cv_is_generated_privately_and_downloaded_without_caching(): void
    {
        Storage::fake('private');
        Storage::fake('public');
        $rubro = \App\Models\Rubro::create(['rubro' => 'Synthetic']);
        $postulante = \App\Models\Postulante::create([
            'nombre' => 'Synthetic', 'apellido' => 'Test', 'dni' => 12345678,
            'telefono' => '123', 'email' => 'synthetic@example.test', 'domicilio' => 'Test',
            'localidad' => 'Test', 'fecha_nacimiento' => '2000-01-01', 'rubro_id' => $rubro->id,
        ]);
        $this->actingAs(User::factory()->create(['rol'=>'operador','activo'=>true]));
        $response = $this->get('/admin/postulantes/'.$postulante->id.'/cv/descargar');
        $response->assertOk()->assertDownload('CV_Synthetic_Test.pdf');
        $this->assertStringContainsString('no-store', $response->headers->get('Cache-Control'));
        $postulante->refresh();
        $this->assertStringStartsWith('%PDF-', Storage::disk('private')->get('cvs/'.$postulante->cv_pdf));
        Storage::disk('public')->assertMissing('cvs/'.$postulante->cv_pdf);
        $this->get('/admin/postulantes/'.$postulante->id.'/cv')->assertOk();
    }

    public function test_document_migration_verifies_content_before_removing_public_copies(): void
    {
        Storage::fake('public');
        Storage::fake('private');
        Storage::disk('public')->put('cvs/synthetic.pdf', '%PDF-synthetic');
        Storage::disk('public')->put('fotos/synthetic.png', 'synthetic image');
        $this->artisan('security:privatize-documents', ['--remove-public' => true])->assertExitCode(0);
        $this->assertSame('%PDF-synthetic', Storage::disk('private')->get('cvs/synthetic.pdf'));
        Storage::disk('public')->assertMissing('cvs/synthetic.pdf');
        Storage::disk('public')->assertMissing('fotos/synthetic.png');
    }

    public function test_document_migration_keeps_originals_if_private_copy_differs(): void
    {
        Storage::fake('public');
        Storage::fake('private');
        Storage::disk('public')->put('cvs/synthetic.pdf', 'original');
        Storage::disk('private')->put('cvs/synthetic.pdf', 'different');
        $this->artisan('security:privatize-documents', ['--remove-public' => true])->assertExitCode(1);
        Storage::disk('public')->assertExists('cvs/synthetic.pdf');
    }

    public function test_csrf_is_required_for_login_in_web_requests(): void
    {
        // Laravel omite CSRF en testing; simular un request web real sin tocar la base productiva.
        $this->app['env'] = 'local';
        $this->post('/admin/login', ['name' => 'synthetic', 'password' => 'incorrect'])->assertStatus(419);
    }

    public function test_exported_company_text_cannot_start_a_spreadsheet_formula(): void
    {
        \App\Models\Empresa::create(['razon_social' => '=1+1', 'cuit' => '20123456789', 'rubro_empresa' => 'Synthetic']);
        $this->actingAs(User::factory()->create(['rol'=>'admin','activo'=>true]));
        $response = $this->get('/admin/configuracion/exportar/empresas');
        $response->assertOk();
        $this->assertStringContainsString("'=1+1", $response->streamedContent());
        $this->assertStringContainsString('no-store', $response->headers->get('Cache-Control'));
    }
}
