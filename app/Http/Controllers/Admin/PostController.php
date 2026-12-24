<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Entradas del blog. Disponible para admin y desarrollador.
 */
class PostController extends Controller
{
    public function index(): View
    {
        $posts = Post::query()->with('author')
            ->orderByRaw('published_at IS NULL DESC')
            ->latest('published_at')
            ->latest()
            ->paginate(15);

        return view('admin.posts.index', compact('posts'));
    }

    public function create(): View
    {
        return view('admin.posts.form', ['post' => new Post(['published_at' => now()])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $post = new Post(['author_id' => $request->user()->id]);
        $this->save($request, $post);

        return redirect()->route('admin.posts.edit', $post)->with('status', $post->isPublished() ? 'Entrada publicada.' : 'Entrada guardada.');
    }

    public function edit(Post $post): View
    {
        return view('admin.posts.form', compact('post'));
    }

    public function update(Request $request, Post $post): RedirectResponse
    {
        $this->save($request, $post);

        return redirect()->route('admin.posts.edit', $post)->with('status', 'Cambios guardados.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $post->deleteCover();
        $post->delete();

        return redirect()->route('admin.posts.index')->with('status', 'Entrada eliminada.');
    }

    private function save(Request $request, Post $post): void
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:200', 'regex:/^[a-z0-9-]+$/', Rule::unique('posts', 'slug')->ignore($post)],
            'excerpt' => ['nullable', 'string', 'max:300'],
            'body' => ['nullable', 'string', 'max:100000'],
            'cover' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'remove_cover' => ['nullable', 'boolean'],
            'video' => ['nullable', 'url:http,https', 'max:255', function ($attribute, $value, $fail) {
                if ($value && ! youtube_id($value)) {
                    $fail('El video debe ser un enlace de YouTube.');
                }
            }],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'published_at' => ['nullable', 'date'],
        ], [
            'slug.regex' => 'La dirección solo puede tener minúsculas, números y guiones.',
        ], [
            'title' => 'título', 'slug' => 'dirección', 'excerpt' => 'resumen', 'body' => 'contenido', 'cover' => 'imagen de portada', 'video' => 'video',
        ]);

        $post->title = $data['title'];
        $post->slug = Post::uniqueSlug(($data['slug'] ?? null) ?: $data['title'], $post->id);
        $post->excerpt = $data['excerpt'] ?? null;
        $post->body = $data['body'] ?? null;
        $post->video = $data['video'] ?? null;
        $post->published_at = $data['status'] === 'published'
            ? (! empty($data['published_at']) ? Carbon::parse($data['published_at']) : ($post->published_at ?? now()))
            : null;

        if ($request->file('cover')) {
            $post->deleteCover();
            $post->cover = $request->file('cover')->store('posts', 'public');
        } elseif ($request->boolean('remove_cover')) {
            $post->deleteCover();
            $post->cover = null;
        }

        $post->save();
    }
}
