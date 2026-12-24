<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\Content;
use Database\Seeders\ContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class ResidenciaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ContentSeeder::class);
    }

    private function solicitud(array $cambios = []): array
    {
        return array_merge([
            'nombre' => 'Hans Weber',
            'pais' => 'Alemania',
            'email' => 'Hans@Example.com',
            'telefono' => '+49 151 1234567',
            'motivo' => 'Residencia / Cédula',
            'mensaje' => 'Quiero mudarme con mi familia.',
            'consentimiento' => '1',
        ], $cambios);
    }

    public function test_pagina_muestra_servicios_pasos_y_formulario(): void
    {
        $this->get('/residencia-legal-y-fiscal')
            ->assertOk()
            ->assertSee('Residencia Legal y Fiscal en Paraguay')
            ->assertSeeInOrder(['Residencia y Cédula', 'Asesoría Fiscal y Societaria', 'Gestión Internacional', 'Integración Cultural y Educativa'])
            ->assertSeeInOrder(['Residencia temporal y cédula', 'Alta fiscal (RUC)', 'Documentación y apostillas', 'Migraciones e Interpol', 'Curso de integración'])
            ->assertSee('Anna Müller')
            ->assertSee('name="motivo"', false)
            ->assertSee('https://wa.me/595972933566?text=', false)
            ->assertDontSee('Descargar guía en PDF'); // sin PDF cargado no hay botón
    }

    public function test_el_boton_de_la_guia_aparece_al_cargar_el_pdf(): void
    {
        Content::where('key', 'residencia.guia')->update(['value' => 'contenidos/guia-residencia.pdf']);
        Cache::flush();

        $this->get('/residencia-legal-y-fiscal')->assertSee('Descargar guía en PDF')->assertSee('guia-residencia.pdf', false);
    }

    public function test_direccion_del_sistema_anterior_redirige(): void
    {
        $this->get('/residencial_legal_fisica')->assertStatus(301)->assertRedirect('/residencia-legal-y-fiscal');
        $this->get('/lista_articulos')->assertStatus(301)->assertRedirect('/articulos');
    }

    public function test_solicitud_llega_a_mensajes_del_panel(): void
    {
        $this->post('/residencia-legal-y-fiscal', $this->solicitud())
            ->assertRedirect(route('residencia').'#diagnostico')
            ->assertSessionHas('residencia_ok');

        $m = ContactMessage::sole();
        $this->assertSame('Hans Weber', $m->name);
        $this->assertSame('hans@example.com', $m->email);
        $this->assertSame('+49 151 1234567', $m->phone);
        $this->assertSame('Residencia: Residencia / Cédula', $m->subject);
        $this->assertStringContainsString('País de origen: Alemania', $m->message);
        $this->assertStringContainsString('Quiero mudarme con mi familia.', $m->message);
    }

    public function test_solicitud_exige_consentimiento_y_motivo_de_la_lista(): void
    {
        $this->post('/residencia-legal-y-fiscal', $this->solicitud(['consentimiento' => null, 'motivo' => 'Inventado']))
            ->assertSessionHasErrors(['consentimiento', 'motivo'], null, 'residencia');

        $this->assertSame(0, ContactMessage::count());
    }

    public function test_solicitud_de_bot_se_descarta(): void
    {
        $this->post('/residencia-legal-y-fiscal', $this->solicitud(['zx_confirmacion' => 'x']))->assertSessionHas('residencia_ok');

        $this->assertSame(0, ContactMessage::count());
    }

    public function test_menu_enlaza_la_pagina(): void
    {
        $this->get('/')->assertSee('href="'.route('residencia').'"', false);
        $this->get('/sitemap.xml')->assertSee(route('residencia'), false);
    }
}
