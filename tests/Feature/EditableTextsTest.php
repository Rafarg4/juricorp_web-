<?php

namespace Tests\Feature;

use App\Models\Content;
use App\Models\Post;
use App\Models\User;
use Database\Seeders\AreaSeeder;
use Database\Seeders\ContentSeeder;
use Database\Seeders\PostSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/** Textos que antes estaban fijos en el código y ahora se editan desde el panel. */
class EditableTextsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([ContentSeeder::class, AreaSeeder::class, PostSeeder::class]);
        Http::fake(['*' => Http::response(['data' => []])]); // API de artículos
    }

    private function cambiar(string $key, ?string $valor): void
    {
        Content::where('key', $key)->update(['value' => $valor]);
        Cache::flush();
    }

    public function test_los_textos_por_defecto_se_ven_igual_que_antes(): void
    {
        $this->get('/')->assertOk()
            ->assertSeeInOrder(['Confidencialidad', 'Ética profesional', 'Atención personalizada'])
            ->assertSee('Teléfonos y correo')
            ->assertSee('Horario de atención')
            ->assertSee('Enviar consulta')
            ->assertSee('Los Olivos');
    }

    public function test_un_texto_editado_se_ve_en_el_sitio(): void
    {
        $this->cambiar('portada.garantias', "Discreción\nCompromiso");
        $this->cambiar('contacto.telefonos_titulo', 'Llámenos');
        $this->cambiar('contacto.boton', 'Enviar mensaje');

        $this->get('/')->assertOk()
            ->assertSeeInOrder(['Discreción', 'Compromiso'])
            ->assertDontSee('Ética profesional')
            ->assertSee('Llámenos')
            ->assertSee('Enviar mensaje')
            ->assertDontSee('Enviar consulta');
    }

    public function test_vaciar_una_opcion_del_menu_la_oculta(): void
    {
        $this->cambiar('menu.olivos', '');
        $this->cambiar('menu.boton', null);

        $this->get('/')->assertOk()
            ->assertDontSee('Los Olivos')
            ->assertDontSee('nav-cta', false)
            ->assertSee('Residencia Legal y Fiscal');
    }

    public function test_los_enlaces_del_menu_y_del_pie_se_pueden_cambiar(): void
    {
        $this->cambiar('menu.olivos_enlace', 'https://ejemplo.test/olivos');
        $this->cambiar('pie.enlaces', "Preguntas frecuentes | /preguntas\nMalicioso | javascript:alert(1)");

        $this->get('/')->assertOk()
            ->assertSee('href="https://ejemplo.test/olivos"', false)
            ->assertSee('href="/preguntas"', false)
            ->assertDontSee('javascript:alert', false);
    }

    public function test_texto_con_marcador_reemplaza_el_nombre_del_area(): void
    {
        $this->cambiar('areas.cta_titulo', '¿Tiene un caso de :area?');

        $this->get('/derecho-penal')->assertOk()->assertSee('¿Tiene un caso de defensa penal y litigación compleja?');
    }

    public function test_sin_los_campos_nuevos_en_la_base_el_sitio_muestra_los_textos_originales(): void
    {
        // Como en un servidor donde todavía no se cargaron los campos nuevos.
        Content::whereIn('section', ['menu', 'textos', 'areas'])->delete();
        Content::whereIn('key', ['portada.garantias', 'pie.enlaces', 'contacto.telefonos_titulo'])->delete();
        Cache::flush();

        $this->get('/')->assertOk()
            ->assertSee('Los Olivos')
            ->assertSee('Área de clientes')
            ->assertSee('Confidencialidad')
            ->assertSee('Teléfonos y correo')
            ->assertSee('href="/articulos"', false)
            ->assertDontSee('servicios-juridicos');
    }

    public function test_todas_las_paginas_cargan_en_modo_edicion(): void
    {
        $user = User::factory()->create();
        $post = Post::published()->first();

        foreach (['/', '/nosotros', '/derecho-penal', '/blog', '/blog/'.$post->slug, '/articulos', '/residencia-legal-y-fiscal'] as $url) {
            $this->actingAs($user)->get($url.'?editar=1')->assertOk()->assertSee('data-edit="menu.inicio"', false);
        }

        $this->actingAs($user)->get('/?editar=1')
            ->assertSee('data-edit="portada.garantias"', false)
            ->assertSee('data-edit="contacto.horario_titulo"', false)
            ->assertSee('data-edit="pie.enlaces"', false);
    }

    public function test_los_campos_nuevos_aparecen_en_el_panel(): void
    {
        $this->actingAs(User::factory()->create())->get(route('admin.contents.index'))->assertOk()
            ->assertSee('Menú')
            ->assertSee('Botones y textos comunes')
            ->assertSee('Páginas de cada área');
    }
}
