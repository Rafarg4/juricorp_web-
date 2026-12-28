{{-- Tarjeta de entrada del blog. Variables: $post, $featured (bool) --}}
<article @class(['post-card', 'is-featured' => $featured ?? false, 'reveal'])>
    <a href="{{ route('blog.show', $post) }}" class="post-card-media" tabindex="-1" aria-hidden="true">
        @if ($post->coverUrl())
            <img src="{{ $post->coverUrl() }}" alt="" loading="lazy">
            @if ($post->video)<span class="post-card-play"><x-admin.icon name="play" :size="22" /></span>@endif
        @else
            <span class="post-card-placeholder"><x-admin.icon name="file-text" :size="34" /></span>
        @endif
    </a>
    <div class="post-card-body">
        <div class="post-meta">
            <span><x-admin.icon name="clock" :size="14" /> {{ $post->published_at?->translatedFormat('j \d\e F, Y') ?? 'Borrador' }}</span>
            <span>{{ $post->readingMinutes() }} {{ texto('textos.min_lectura', 'min de lectura') }}</span>
        </div>
        <h3><a href="{{ route('blog.show', $post) }}">{{ $post->title }}</a></h3>
        <p>{{ $post->summary($featured ?? false ? 240 : 140) }}</p>
        <a href="{{ route('blog.show', $post) }}" class="link-arrow">{{ texto('textos.leer_mas', 'Leer más') }} <x-admin.icon name="arrow-right" :size="15" /></a>
        @if (edit_mode())
            <a href="{{ route('admin.posts.edit', $post) }}" class="ie-btn ie-btn-dark ie-exit ie-post-edit"><x-admin.icon name="pencil" :size="14" /> Editar entrada</a>
        @endif
    </div>
</article>
