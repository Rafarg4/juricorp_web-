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
        $this->assertSame(11, Area::count());
        $this->assertSame('derecho-penal', Area::where('slug', 'accidentes-de-transito')->first()->parent->slug);
        $this->assertSame(3, Post::published()->count());
        $this->assertSame('255.000', content('prepago.plan1_precio'));
        $this->assertSame('495.000', content('prepago.plan2_precio'));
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
        $this->assertSame(11, Area::count());
        $this->assertSame(3, Post::count());
    }

    public function test_home_lists_areas_plans_and_posts(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Derecho Civil')
            ->assertSee(url('/sucesiones'), false)
            ->assertSee('Plan Esencial')
            ->assertSee('185.000')
            ->assertSee('Conflicto por herencia');
    }

    public function test_static_pages_render(): void
    {
        $this->get(route('nosotros'))->assertOk()->assertSee('Nuestro equipo profesional')->assertSee('Villanueva');
        $this->get(route('prepago'))->assertOk()->assertSee('Ver cobertura completa')->assertSee('Contrato mínimo de 12 meses');
        $this->get(route('medicos'))->assertOk()->assertSee('/img/servicios/medicos-banner.png');
        $this->get(route('sitemap'))->assertOk()->assertSee(url('/derecho-penal'));
    }

    public function test_area_pages_keep_old_urls(): void
    {
        $this->get('/derecho-penal')
            ->assertOk()
            ->assertSee('Especialidades')
            ->assertSee(url('/accidentes-de-transito'), false);

        $this->get('/accidentes-de-transito')->assertOk()->assertSee('Derecho Penal');
        $this->get('/no-existe')->assertNotFound();
    }

    public function test_legacy_urls_redirect(): void
    {
        $this->get('/suceciones')->assertRedirect('/sucesiones')->assertStatus(301);
        $this->get('/team')->assertRedirect('/nosotros');
        $this->get('/contacto')->assertRedirect('/#contacto');
        $this->get('/servicio-juridico-prepago')->assertRedirect('/servicios-juridicos');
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
            ->assertSee('Médicos y odontólogos')
            ->assertSee('Servicio jurídico prepago');
    }
}
