<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Database\Seeders\ContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BlogTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ContentSeeder::class);
    }

    public function test_empty_blog_shows_friendly_message(): void
    {
        $this->get(route('blog.index'))->assertOk()->assertSee('Todavía no hay publicaciones');
    }

    public function test_admin_creates_and_publishes_post(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();

        $this->actingAs($admin)->get(route('admin.posts.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.posts.create'))->assertOk();

        $this->actingAs($admin)->post(route('admin.posts.store'), [
            'title' => 'Comenzaron las obras del Club House',
            'excerpt' => 'Un gran paso para el proyecto.',
            'body' => "## Avances\n\nEsta semana **comenzaron** las obras.\n\n<script>alert(1)</script>",
            'cover' => UploadedFile::fake()->image('obra.jpg', 1600, 900),
            'status' => 'published',
        ])->assertSessionHasNoErrors();

        $post = Post::first();
        $this->assertSame('comenzaron-las-obras-del-club-house', $post->slug);
        $this->assertTrue($post->isPublished());
        Storage::disk('public')->assertExists($post->cover);

        $this->get(route('blog.index'))->assertOk()->assertSee('Comenzaron las obras del Club House');
        $this->get(route('blog.show', $post))
            ->assertOk()
            ->assertSee('<h2>Avances</h2>', false)
            ->assertSee('<strong>comenzaron</strong>', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_drafts_and_scheduled_posts_are_hidden_from_visitors(): void
    {
        $draft = Post::create(['title' => 'Borrador secreto', 'slug' => 'borrador-secreto', 'body' => 'x']);
        $future = Post::create(['title' => 'Programada', 'slug' => 'programada', 'body' => 'x', 'published_at' => now()->addWeek()]);

        $this->get(route('blog.index'))->assertDontSee('Borrador secreto')->assertDontSee('Programada');
        $this->get(route('blog.show', $draft))->assertNotFound();
        $this->get(route('blog.show', $future))->assertNotFound();

        // Los usuarios del panel pueden ver la vista previa
        $this->actingAs(User::factory()->create())->get(route('blog.show', $draft))->assertOk()->assertSee('Borrador');
    }

    public function test_slugs_are_unique_and_deleting_removes_cover(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();

        foreach ([1, 2] as $i) {
            $this->actingAs($admin)->post(route('admin.posts.store'), ['title' => 'Novedades', 'status' => 'draft', 'cover' => UploadedFile::fake()->image("c$i.jpg")]);
        }
        $this->assertEqualsCanonicalizing(['novedades', 'novedades-2'], Post::pluck('slug')->all());

        $post = Post::where('slug', 'novedades-2')->first();
        $cover = $post->cover;
        $this->actingAs($admin)->delete(route('admin.posts.destroy', $post))->assertRedirect(route('admin.posts.index'));
        Storage::disk('public')->assertMissing($cover);
    }

    public function test_menu_links_to_pages(): void
    {
        $this->get('/')
            ->assertSee(route('nosotros'), false)
            ->assertSee(route('prepago'), false)
            ->assertSee(route('medicos'), false)
            ->assertSee(route('blog.index'), false);
    }

    public function test_post_with_youtube_video(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)->post(route('admin.posts.store'), [
            'title' => 'Video de prueba', 'status' => 'published', 'video' => 'https://www.youtube.com/watch?v=rH5DYmIAZoQ',
        ])->assertSessionHasNoErrors();

        $this->get(route('blog.show', 'video-de-prueba'))
            ->assertOk()
            ->assertSee('https://www.youtube-nocookie.com/embed/rH5DYmIAZoQ', false);

        $this->actingAs($admin)->post(route('admin.posts.store'), [
            'title' => 'Otro', 'status' => 'draft', 'video' => 'https://vimeo.com/123',
        ])->assertSessionHasErrors('video');
    }
}
