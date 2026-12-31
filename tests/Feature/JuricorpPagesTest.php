<?php

namespace Tests\Feature;

use App\Models\Area;
use App\Models\Content;
use App\Models\Post;
use App\Models\User;
use Database\Seeders\AreaSeeder;
use Database\Seeders\ContentSeeder;
use Database\Seeders\PostSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class JuricorpPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([ContentSeeder::class, AreaSeeder::class, PostSeeder::class]);
    }

    public function test_seeders_load_old_site_content(): void
    {
        $this->assertSame(19, Area::count());
        $this->assertSame('derecho-penal', Area::where('slug', 'accidentes-de-transito')->first()->parent->slug);
        // Las publicaciones sobre casos particulares quedan como borrador (confidencialidad).
        $this->assertSame(1, Post::published()->count());
        $this->assertSame('Prevención', Area::where('slug', 'penal-preventivo-empresarial')->value('grupo'));
        $this->assertNull(Area::where('slug', 'el-desalojo')->value('grupo'));
        $this->assertStringContainsString('César', content('nosotros.equipo'));
    }

    public function test_seeders_never_overwrite_panel_edits(): void
    {
        Content::where('key', 'portada.titulo')->update(['value' => 'Editado']);
        Area::where('slug', 'derecho-civil')->update(['title' => 'Civil editado']);

        $this->seed([ContentSeeder::class, AreaSeeder::class, PostSeeder::class]);
        Cache::forget(Content::CACHE_KEY);

        $this->assertSame('Editado', content('portada.titulo'));
        $this->assertSame('Civil editado', Area::where('slug', 'derecho-civil')->value('title'));
        $this->assertSame(19, Area::count());
        $this->assertSame(3, Post::count());
    }

    public function test_home_lists_areas_and_posts_without_plans(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Litigios civiles y comerciales')
            ->assertSee('Derecho administrativo y constitucional')
            ->assertSee('Derecho financiero y reestructuración')
            ->assertSee(url('/sucesiones'), false)
            ->assertDontSee('Plan Esencial')
            ->assertDontSee('Plan Cabal')
            ->assertDontSee('prepago')
            ->assertDontSee('185.000')
            ->assertSee('Retiro de vías del tren')
            ->assertDontSee('Conflicto por herencia')
            ->assertDontSee('Squef')
            // Grupos de áreas y sectores.
            ->assertSeeInOrder(['Penal y empresas', 'Inversión y patrimonio', 'Controversias', 'Prevención', 'Desarrollo'])
            ->assertSee('Sistema Legal de Franquicias')
            ->assertSee('Sectores que atendemos')
            ->assertSee('Inversionistas internacionales')
            ->assertSee('href="/residencia-legal-y-fiscal"', false);
    }

    public function test_static_pages_render(): void
    {
        $this->get(route('nosotros'))->assertOk()->assertSee('Nuestro equipo profesional')->assertSee('Villanueva');
        $this->get(route('sitemap'))->assertOk()->assertSee(url('/derecho-penal'))->assertDontSee('servicios-juridicos')->assertDontSee('medicos-y-odontologos');
    }

    public function test_area_pages_keep_old_urls(): void
    {
        $this->get('/derecho-penal')
            ->assertOk()
            ->assertSee('Especialidades')
            ->assertSee(url('/accidentes-de-transito'), false)
            ->assertSee('Responsabilidad penal profesional')
            ->assertSee('Solicitar reunión profesional');

        $this->get('/accidentes-de-transito')->assertOk()->assertSee('Defensa penal y litigación compleja');
        $this->get('/derecho-financiero-y-reestructuracion')->assertOk()->assertSee('Convocatoria de acreedores');
        $this->get('/penal-preventivo-empresarial')->assertOk()->assertSee('no garantiza la ausencia de investigaciones');
        $this->get('/no-existe')->assertNotFound();
    }

    public function test_menu_groups_areas(): void
    {
        $this->get('/nosotros')
            ->assertOk()
            ->assertSee('dropdown-wide', false)
            ->assertSee('<span class="dropdown-group-title">Prevención</span>', false)
            ->assertSee(url('/carpeta-legal-integral'), false)
            ->assertDontSee('class="dropdown-sub"', false);
    }

    public function test_sectors_ignore_unsafe_links(): void
    {
        Content::where('key', 'inicio.sectores')->update(['value' => "Uno | texto | javascript:alert(1)\nDos | texto | //otro.test\nTres | texto | /sucesiones\nCuatro | sin enlace"]);
        Cache::forget(Content::CACHE_KEY);

        $this->assertSame([null, null, '/sucesiones', null], array_column(content_sectores('inicio.sectores'), 'url'));
        $this->get('/')->assertOk()->assertDontSee('javascript:alert', false)->assertDontSee('//otro.test', false)->assertSee('Cuatro');
    }

    public function test_panel_saves_group_only_for_main_areas(): void
    {
        $user = User::factory()->create();
        $sociedades = Area::where('slug', 'sociedades')->first();

        $this->actingAs($user)->put(route('admin.areas.update', $sociedades), [
            'title' => 'Sociedades', 'slug' => 'sociedades', 'grupo' => 'Prevención', 'parent_id' => $sociedades->parent_id, 'active' => 1,
        ])->assertSessionHasNoErrors();
        $this->assertNull($sociedades->fresh()->grupo);

        $penal = Area::where('slug', 'derecho-penal')->first();
        $this->actingAs($user)->put(route('admin.areas.update', $penal), [
            'title' => $penal->title, 'slug' => 'derecho-penal', 'grupo' => '  Litigios  ', 'active' => 1, 'featured' => 1,
        ])->assertSessionHasNoErrors();
        $this->assertSame('Litigios', $penal->fresh()->grupo);
    }

    public function test_legacy_urls_redirect(): void
    {
        $this->get('/suceciones')->assertRedirect('/sucesiones')->assertStatus(301);
        $this->get('/team')->assertRedirect('/nosotros');
        $this->get('/contacto')->assertRedirect('/#contacto');
        $this->get('/servicio-juridico-prepago')->assertRedirect('/')->assertStatus(301);
        $this->get('/servicios-juridicos')->assertRedirect('/')->assertStatus(301);
        $this->get('/medicos-y-odontologos')->assertRedirect('/negligencias-medicas')->assertStatus(301);
        $this->get('/negligencias-medicas')->assertOk();
        $this->get('/titulo-de-prueba')->assertRedirect('/blog/conflicto-por-herencia');
    }

    public function test_hidden_areas_only_for_panel_users(): void
    {
        Area::where('slug', 'el-desalojo')->update(['active' => false]);

        $this->get('/el-desalojo')->assertNotFound();
        $this->get('/')->assertDontSee(url('/el-desalojo'), false);
        $this->actingAs(User::factory()->create())->get('/el-desalojo')->assertOk()->assertSee('Oculta');
    }

    public function test_admin_manages_areas(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();
        $penal = Area::where('slug', 'derecho-penal')->first();

        $this->actingAs($admin)->get(route('admin.areas.index'))->assertOk()->assertSee('Accidentes de tránsito');
        $this->actingAs($admin)->get(route('admin.areas.create'))->assertOk();

        $this->actingAs($admin)->post(route('admin.areas.store'), [
            'title' => 'Derecho de Familia',
            'excerpt' => 'Divorcios, alimentos y régimen de convivencia.',
            'body' => "## Qué hacemos\n\n- Divorcios",
            'image' => UploadedFile::fake()->image('familia.jpg', 1200, 800),
            'active' => 1,
            'featured' => 1,
        ])->assertSessionHasNoErrors();

        $area = Area::where('slug', 'derecho-de-familia')->firstOrFail();
        Storage::disk('public')->assertExists($area->image);
        $this->get('/derecho-de-familia')->assertOk()->assertSee('<h2>Qué hacemos</h2>', false);

        // Sub-área de otra área
        $this->actingAs($admin)->put(route('admin.areas.update', $area), [
            'title' => 'Derecho de Familia', 'slug' => 'familia', 'parent_id' => $penal->id, 'active' => 1,
        ])->assertSessionHasNoErrors();
        $this->assertSame($penal->id, $area->fresh()->parent_id);

        // Un área con sub-áreas no puede quedar dentro de otra
        $this->actingAs($admin)->put(route('admin.areas.update', $penal), [
            'title' => 'Derecho Penal', 'parent_id' => Area::where('slug', 'derecho-civil')->value('id'),
        ])->assertSessionHasErrors('parent_id');

        // Direcciones reservadas o repetidas
        $this->actingAs($admin)->post(route('admin.areas.store'), ['title' => 'X', 'slug' => 'blog'])->assertSessionHasErrors('slug');
        $this->actingAs($admin)->post(route('admin.areas.store'), ['title' => 'X', 'slug' => 'derecho-civil'])->assertSessionHasErrors('slug');

        $image = $area->fresh()->image;
        $area = $area->fresh();
        $this->actingAs($admin)->delete(route('admin.areas.destroy', $area))->assertRedirect(route('admin.areas.index'));
        $this->assertModelMissing($area);
        Storage::disk('public')->assertMissing($image);
    }

    public function test_area_edit_link_in_edit_mode(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/derecho-civil?editar=1')
            ->assertOk()
            ->assertSee('Editar esta área en el panel');
    }

    public function test_panel_menu_uses_friendly_section_names(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('admin.contents.index'))
            ->assertOk()
            ->assertSee('Botones y textos comunes')
            ->assertDontSee('Médicos y odontólogos')
            ->assertDontSee('Servicio jurídico prepago');
    }
}
