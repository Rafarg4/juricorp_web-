<?php

namespace Tests\Feature;

use Database\Seeders\ContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/** Artículos leídos de la API del sistema JuriCorp (siempre simulada: nunca se llama al sistema real). */
class ArticulosTest extends TestCase
{
    use RefreshDatabase;

    private const API = 'https://api.test/api';

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ContentSeeder::class);
        config(['services.panel.url' => self::API, 'services.panel.token' => 'secreto-de-prueba']);
        Http::preventStrayRequests();
    }

    private function articulo(array $cambios = []): array
    {
        return array_merge([
            'id' => 2,
            'nombre' => 'Derecho Comercial: Nuevos Criterios',
            'descripcion' => 'Primer párrafo del artículo.  Segundo párrafo con más detalle.',
            'documento' => '123_criterios.pdf',
            'documento_url' => 'https://api.test/documento_articulos/123_criterios.pdf',
            'estado' => 'ACTIVO',
            'abogado' => 'Dra. Maria Aquino',
            'fecha_creacion' => '2025-09-28 15:26:59',
            'promedio_calificacion' => 4.3,
            'total_comentarios' => 3,
        ], $cambios);
    }

    private function fakeApi(): void
    {
        Http::fake([
            self::API.'/articulos' => Http::response(['data' => [
                $this->articulo(),
                $this->articulo(['id' => 4, 'nombre' => 'Propiedad intelectual y semillas', 'fecha_creacion' => '2026-09-17 11:48:44', 'total_comentarios' => 0, 'promedio_calificacion' => 0]),
            ], 'total' => 2]),
            self::API.'/articulos/2' => Http::response([
                'articulo' => $this->articulo(),
                'comentarios' => [['id' => 3, 'autor' => 'Rodrigo Bogado', 'comentario' => 'Muy interesante el artículo', 'calificacion' => 3, 'fecha_creacion' => '2025-09-28 21:01:16', 'id_articulos_ley' => 2]],
                'stats' => ['total' => 1, 'promedio' => 3],
            ]),
            self::API.'/articulos/*' => Http::response(['message' => ''], 404),
        ]);
    }

    public function test_lista_muestra_los_articulos_del_mas_nuevo_al_mas_viejo(): void
    {
        $this->fakeApi();

        $this->get('/articulos')
            ->assertOk()
            ->assertSeeInOrder(['Propiedad intelectual y semillas', 'Derecho Comercial: Nuevos Criterios'])
            ->assertSee('Dra. Maria Aquino')
            ->assertSee('3 opiniones')
            ->assertSee('/articulos/2/derecho-comercial-nuevos-criterios', false);
    }

    public function test_la_lista_se_guarda_en_cache(): void
    {
        $this->fakeApi();

        $this->get('/articulos')->assertOk();
        $this->get('/articulos')->assertOk();

        Http::assertSentCount(1);
    }

    public function test_si_el_sistema_no_responde_se_muestra_un_aviso(): void
    {
        Http::fake([self::API.'/*' => Http::response('error', 500)]);

        $this->get('/articulos')->assertOk()->assertSee('No pudimos cargar los artículos');
    }

    public function test_detalle_muestra_parrafos_documento_y_comentarios(): void
    {
        $this->fakeApi();

        $this->get('/articulos/2/derecho-comercial-nuevos-criterios')
            ->assertOk()
            ->assertSee('<p class="prose-lead">Primer párrafo del artículo.</p>', false)
            ->assertSee('<p>Segundo párrafo con más detalle.</p>', false)
            ->assertSee('https://api.test/documento_articulos/123_criterios.pdf', false)
            ->assertSee('Documento PDF')
            ->assertSee('Rodrigo Bogado')
            ->assertSee('Propiedad intelectual y semillas'); // "otros artículos"
    }

    public function test_direccion_corta_o_con_otro_titulo_redirige_a_la_definitiva(): void
    {
        $this->fakeApi();

        $this->get('/articulos/2')->assertStatus(301)->assertRedirect('/articulos/2/derecho-comercial-nuevos-criterios');
        $this->get('/articulos/2/titulo-viejo')->assertStatus(301)->assertRedirect('/articulos/2/derecho-comercial-nuevos-criterios');
    }

    public function test_articulo_inexistente_da_404(): void
    {
        $this->fakeApi();

        $this->get('/articulos/999')->assertNotFound();
    }

    public function test_no_enlaza_documentos_con_direcciones_peligrosas(): void
    {
        Http::fake([
            self::API.'/articulos' => Http::response(['data' => []]),
            self::API.'/articulos/2' => Http::response(['articulo' => $this->articulo(['documento_url' => 'javascript:alert(1)']), 'comentarios' => [], 'stats' => []]),
        ]);

        $this->get('/articulos/2/derecho-comercial-nuevos-criterios')
            ->assertOk()
            ->assertDontSee('javascript:alert', false)
            ->assertDontSee('Descargar documento');
    }

    public function test_comentario_se_envia_al_sistema_con_el_token(): void
    {
        Http::fake([self::API.'/articulos/2/comentarios' => Http::response(['status' => 'success'], 201)]);
        $pagina = url('/articulos/2/derecho-comercial-nuevos-criterios');

        $this->from($pagina)
            ->post('/articulos/2/comentarios', ['autor' => 'Ana', 'comentario' => 'Muy claro, gracias.', 'calificacion' => 5])
            ->assertRedirect($pagina.'#comentarios')
            ->assertSessionHas('comentario_ok');

        Http::assertSent(fn (Request $r) => $r->url() === self::API.'/articulos/2/comentarios'
            && $r->hasHeader('X-Api-Token', 'secreto-de-prueba')
            && $r['autor'] === 'Ana' && $r['calificacion'] === 5);
    }

    public function test_comentario_incompleto_no_se_envia(): void
    {
        Http::fake();

        $this->post('/articulos/2/comentarios', ['autor' => '', 'comentario' => 'Hola'])
            ->assertSessionHasErrors(['autor', 'calificacion'], null, 'comentario');

        Http::assertNothingSent();
    }

    public function test_comentario_de_bot_se_descarta_sin_enviar(): void
    {
        Http::fake();

        $this->post('/articulos/2/comentarios', ['autor' => 'Bot', 'comentario' => 'spam spam', 'calificacion' => 5, 'zx_confirmacion' => 'x'])
            ->assertSessionHas('comentario_ok');

        Http::assertNothingSent();
    }

    public function test_si_el_sistema_falla_al_comentar_se_avisa_y_se_conserva_lo_escrito(): void
    {
        Http::fake([self::API.'/*' => Http::response('caído', 500)]);

        $this->post('/articulos/2/comentarios', ['autor' => 'Ana', 'comentario' => 'Muy claro, gracias.', 'calificacion' => 4])
            ->assertSessionHas('comentario_error')
            ->assertSessionHasInput('comentario', 'Muy claro, gracias.');
    }

    public function test_errores_de_validacion_del_sistema_se_muestran_en_el_formulario(): void
    {
        Http::fake([self::API.'/*' => Http::response(['message' => 'Datos inválidos', 'errors' => ['comentario' => ['El comentario es muy corto.']]], 422)]);

        $this->post('/articulos/2/comentarios', ['autor' => 'Ana', 'comentario' => 'Hola', 'calificacion' => 4])
            ->assertSessionHasErrors(['comentario' => 'El comentario es muy corto.'], null, 'comentario');
    }

    public function test_menu_y_sitemap_enlazan_la_pagina_de_articulos(): void
    {
        Http::fake();

        $this->get('/')->assertSee('href="'.route('articulos.index').'"', false);
        $this->get('/sitemap.xml')->assertSee(route('articulos.index'), false);
    }
}
