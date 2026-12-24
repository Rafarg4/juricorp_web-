<?php

namespace Tests\Feature;

use App\Models\Content;
use App\Models\User;
use Database\Seeders\ContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class InlineEditTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ContentSeeder::class);
    }

    public function test_visitors_never_see_edit_mode(): void
    {
        $this->get('/?editar=1')
            ->assertOk()
            ->assertDontSee('data-edit=', false)
            ->assertDontSee('Modo edición');
    }

    public function test_panel_users_see_editable_page(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('admin.inline.start'))->assertRedirect(route('home', ['editar' => 1]));

        $this->actingAs($user)->get('/?editar=1')
            ->assertOk()
            ->assertSee('Modo edición')
            ->assertSee('data-edit="portada.subtitulo"', false)
            ->assertSee('data-edit="portada.imagen"', false)
            ->assertSee('data-edit-link="portada.boton_enlace"', false);

        // Sin ?editar=1 se ve la página normal aunque esté logueado
        $this->actingAs($user)->get('/')->assertDontSee('data-edit=', false);
    }

    public function test_inline_text_update(): void
    {
        $this->actingAs(User::factory()->create())
            ->postJson(route('admin.inline.update', 'inicio.areas_titulo'), ['value' => '  Nuevo título  '])
            ->assertOk()
            ->assertJson(['value' => 'Nuevo título']);

        $this->assertSame('Nuevo título', content('inicio.areas_titulo'));
    }

    public function test_inline_update_validates_by_type(): void
    {
        $this->actingAs(User::factory()->create())
            ->postJson(route('admin.inline.update', 'contacto.email'), ['value' => 'no-es-email'])
            ->assertUnprocessable();
    }

    public function test_inline_image_upload_replaces_file(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $first = $this->actingAs($user)
            ->post(route('admin.inline.update', 'nosotros.imagen'), ['file' => UploadedFile::fake()->image('a.jpg')], ['Accept' => 'application/json'])
            ->assertOk()->json();
        Storage::disk('public')->assertExists($first['value']);
        $this->assertStringContainsString('/uploads/contents/', $first['url']);

        $second = $this->actingAs($user)
            ->post(route('admin.inline.update', 'nosotros.imagen'), ['file' => UploadedFile::fake()->image('b.jpg')], ['Accept' => 'application/json'])
            ->assertOk()->json();
        Storage::disk('public')->assertMissing($first['value']);
        Storage::disk('public')->assertExists($second['value']);
    }

    public function test_guests_cannot_save(): void
    {
        $this->postJson(route('admin.inline.update', 'inicio.areas_titulo'), ['value' => 'Hack'])->assertUnauthorized();
        $this->assertNotSame('Hack', Content::where('key', 'inicio.areas_titulo')->value('value'));
    }
}
