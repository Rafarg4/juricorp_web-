<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\Content;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => Role::Admin]);
    }

    private function developer(): User
    {
        return User::factory()->create(['role' => Role::Developer]);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));
        $this->get(route('admin.login'))->assertOk();
    }

    public function test_user_can_login_and_inactive_user_cannot(): void
    {
        $user = $this->admin();

        $this->post(route('admin.login.attempt'), ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($user);

        auth()->logout();
        $inactive = User::factory()->create(['is_active' => false]);
        $this->post(route('admin.login.attempt'), ['email' => $inactive->email, 'password' => 'password'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_admin_cannot_access_developer_sections(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('admin.contents.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.users.index'))->assertForbidden();
        $this->actingAs($admin)->get(route('admin.fields.index'))->assertForbidden();
    }

    public function test_admin_cannot_manage_users_in_any_way(): void
    {
        $admin = $this->admin();
        $other = $this->developer();

        $this->actingAs($admin)->get(route('admin.users.index'))->assertForbidden();
        $this->actingAs($admin)->get(route('admin.users.create'))->assertForbidden();
        $this->actingAs($admin)->get(route('admin.users.edit', $other))->assertForbidden();
        $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Intruso', 'email' => 'x@test.com', 'role' => 'developer',
            'password' => 'secreto123', 'password_confirmation' => 'secreto123',
        ])->assertForbidden();
        $this->actingAs($admin)->put(route('admin.users.update', $other), ['name' => 'X', 'email' => $other->email, 'role' => 'admin'])->assertForbidden();
        $this->actingAs($admin)->delete(route('admin.users.destroy', $other))->assertForbidden();

        $this->assertDatabaseMissing('users', ['email' => 'x@test.com']);
        $this->assertTrue($other->fresh()->isDeveloper());

        // Y no ve el menú de Usuarios
        $this->actingAs($admin)->get(route('admin.dashboard'))->assertDontSee(route('admin.users.index'), false);
    }

    public function test_developer_can_access_everything(): void
    {
        $dev = $this->developer();
        $this->seed(\Database\Seeders\ContentSeeder::class);

        foreach (['admin.dashboard', 'admin.contents.index', 'admin.users.index', 'admin.fields.index', 'admin.fields.create', 'admin.users.create', 'admin.profile.edit'] as $route) {
            $this->actingAs($dev)->get(route($route))->assertOk();
        }
        $this->actingAs($dev)->get(route('admin.contents.edit', 'portada'))->assertOk()->assertSee('portada.titulo');
    }

    public function test_admin_can_edit_texts_and_upload_images(): void
    {
        Storage::fake('public');
        $this->seed(\Database\Seeders\ContentSeeder::class);
        $title = Content::where('key', 'portada.titulo')->first();
        $image = Content::where('key', 'portada.imagen')->first();

        $this->actingAs($this->admin())
            ->put(route('admin.contents.update', 'portada'), [
                'fields' => [
                    $title->id => 'Nuevo título',
                    $image->id => UploadedFile::fake()->image('portada.jpg'),
                ],
            ])
            ->assertRedirect(route('admin.contents.edit', 'portada'))
            ->assertSessionHasNoErrors();

        $this->assertSame('Nuevo título', content('portada.titulo'));
        Storage::disk('public')->assertExists($image->fresh()->value);
        $this->assertStringContainsString('/uploads/contents/', content('portada.imagen'));

        // Quitar la imagen borra el archivo.
        $path = $image->fresh()->value;
        $this->put(route('admin.contents.update', 'portada'), ['remove' => [$image->id => 1]]);
        Storage::disk('public')->assertMissing($path);
        $this->assertNull(content('portada.imagen'));
    }

    public function test_image_field_rejects_non_images(): void
    {
        $this->seed(\Database\Seeders\ContentSeeder::class);
        $image = Content::where('key', 'portada.imagen')->first();

        $this->actingAs($this->admin())
            ->put(route('admin.contents.update', 'portada'), [
                'fields' => [$image->id => UploadedFile::fake()->create('x.svg', 10, 'image/svg+xml')],
            ])
            ->assertSessionHasErrors("fields.{$image->id}");
    }

    public function test_developer_manages_fields_and_users(): void
    {
        $dev = $this->developer();

        $this->actingAs($dev)->post(route('admin.fields.store'), [
            'section' => 'nosotros', 'key' => 'nosotros.lema', 'label' => 'Lema', 'type' => 'text', 'sort' => 5,
        ])->assertRedirect(route('admin.fields.index'));
        $this->assertDatabaseHas('contents', ['key' => 'nosotros.lema']);

        $this->actingAs($dev)->post(route('admin.users.store'), [
            'name' => 'Cliente', 'email' => 'cliente@test.com', 'role' => 'admin',
            'password' => 'secreto123', 'password_confirmation' => 'secreto123', 'is_active' => 1,
        ])->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', ['email' => 'cliente@test.com', 'role' => 'admin']);

        // No puede borrarse ni quitarse el rol a sí mismo.
        $this->actingAs($dev)->delete(route('admin.users.destroy', $dev))->assertSessionHasErrors('user');
        $this->actingAs($dev)->put(route('admin.users.update', $dev), [
            'name' => $dev->name, 'email' => $dev->email, 'role' => 'admin',
        ]);
        $this->assertTrue($dev->fresh()->isDeveloper());
    }
}
