<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\Content;
use App\Models\Subscriber;
use App\Models\User;
use Database\Seeders\ContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ContentSeeder::class);
    }

    public function test_home_renders_editable_content(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Juricorp Villanueva')
            ->assertSee('Escríbanos su consulta')
            ->assertSee('/img/portada/edificio-mariscal.jpg')
            ->assertDontSee('Plan Cabal')
            ->assertSee('071 208 538');

        Content::where('key', 'portada.titulo')->update(['value' => 'Título cambiado desde el panel']);
        \Illuminate\Support\Facades\Cache::forget(Content::CACHE_KEY);

        $this->get('/')->assertSee('Título cambiado desde el panel');
    }

    public function test_contact_form_stores_message(): void
    {
        $this->post(route('contact.store'), [
            'name' => 'Ana', 'email' => 'ana@test.com', 'phone' => '0985 123 456', 'subject' => 'Sucesión', 'message' => 'Hola',
        ])->assertRedirect(route('home').'#contacto')->assertSessionHas('contact_ok');

        $this->assertDatabaseHas('contact_messages', ['email' => 'ana@test.com', 'subject' => 'Sucesión', 'phone' => '0985 123 456']);
    }

    public function test_contact_form_validates_and_blocks_bots(): void
    {
        $this->from('/')->post(route('contact.store'), ['name' => '', 'email' => 'mal'])
            ->assertSessionHasErrorsIn('contact', ['name', 'email', 'subject']);

        $this->post(route('contact.store'), [
            'name' => 'Bot', 'email' => 'bot@spam.com', 'subject' => 'x', 'zx_confirmacion' => 'spam',
        ]);
        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_browser_autofill_does_not_discard_real_messages(): void
    {
        // Antes, el autocompletado rellenaba el campo trampa "website" y el mensaje se perdía.
        $this->post(route('contact.store'), [
            'name' => 'Ana', 'email' => 'ana@test.com', 'subject' => 'Consulta', 'website' => 'https://mi-sitio.com',
        ])->assertSessionHas('contact_ok');

        $this->assertDatabaseHas('contact_messages', ['email' => 'ana@test.com']);
    }

    public function test_subscription_is_unique(): void
    {
        $this->post(route('subscribe.store'), ['email' => 'Uno@Test.com'])->assertSessionHas('subscribe_ok');
        $this->post(route('subscribe.store'), ['email' => 'uno@test.com']);

        $this->assertSame(1, Subscriber::count());
    }

    public function test_admin_can_read_messages_and_subscribers(): void
    {
        $message = ContactMessage::create(['name' => 'Ana', 'email' => 'ana@test.com', 'phone' => '0985 123 456', 'subject' => 'Consulta']);
        Subscriber::create(['email' => 'uno@test.com']);
        $admin = User::factory()->create();

        $this->actingAs($admin)->get(route('admin.messages.index'))->assertOk()->assertSee('Consulta');
        $this->actingAs($admin)->get(route('admin.messages.show', $message))->assertOk()->assertSee('0985 123 456')->assertSee('wa.me/595985123456', false);
        $this->assertNotNull($message->fresh()->read_at);

        $this->actingAs($admin)->get(route('admin.subscribers.index'))->assertOk()->assertSee('uno@test.com');
        $this->actingAs($admin)->get(route('admin.subscribers.export'))->assertOk();
        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
    }
}
