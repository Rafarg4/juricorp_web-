@extends('site.layouts.app')

@section('title', $post->title.' · '.content('general.nombre_sitio', config('app.name')))
@section('description', $post->summary(160))

@push('head')
    <meta property="og:type" content="article">
    @if ($post->coverUrl())<meta property="og:image" content="{{ $post->coverUrl() }}">@endif
@endpush

@section('content')
    <section class="page-hero post-hero">
        @if ($post->coverUrl())
            <img class="page-hero-img" src="{{ $post->coverUrl() }}" alt="">
        @elseif (content('blog.portada_imagen'))
            <img class="page-hero-img" src="{{ content('blog.portada_imagen') }}" alt="">
        @endif
        <div class="page-hero-overlay"></div>
        <div class="container page-hero-content">
            <nav class="breadcrumb" aria-label="Ruta">
                <a href="{{ route('home') }}">Inicio</a>
                <x-admin.icon name="chevron-right" :size="14" />
                <a href="{{ route('blog.index') }}">{{ content('blog.portada_titulo', 'Blog') }}</a>
            </nav>
            @unless ($post->isPublished())
                <span class="status status-light"><span class="dot"></span>{{ $post->isScheduled() ? 'Programada · '.$post->published_at->translatedFormat('j \d\e F, H:i') : 'Borrador · solo visible para el panel' }}</span>
            @endunless
            <h1 class="page-title post-title">{{ $post->title }}</h1>
            <div class="post-meta post-meta-light">
                <span><x-admin.icon name="clock" :size="15" /> {{ $post->published_at?->translatedFormat('j \d\e F, Y') ?? 'Sin publicar' }}</span>
                <span>{{ $post->readingMinutes() }} {{ texto('textos.min_lectura', 'min de lectura') }}</span>
                @if ($post->author)<span><x-admin.icon name="user" :size="15" /> {{ $post->author->name }}</span>@endif
            </div>
        </div>
    </section>

    <section class="section section-tight">
        <div class="container post-layout">
            <article class="prose">
                @if ($post->excerpt)<p class="prose-lead">{{ $post->excerpt }}</p>@endif
                @if ($post->videoEmbedUrl())
                    <div class="video-embed"><iframe src="{{ $post->videoEmbedUrl() }}" title="{{ $post->title }}" loading="lazy" allow="accelerometer; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe></div>
                @endif
                {{ $post->bodyHtml() }}
            </article>

            <aside class="post-aside">
                <div class="share-card">
                    <h3>{{ texto('textos.compartir', 'Compartir') }}</h3>
                    <div class="social-buttons">
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(route('blog.show', $post)) }}" target="_blank" rel="noopener" class="social-btn fb"><x-admin.icon name="facebook" :size="16" /> Facebook</a>
                        <a href="https://wa.me/?text={{ urlencode($post->title.' '.route('blog.show', $post)) }}" target="_blank" rel="noopener" class="social-btn wa"><x-admin.icon name="message-circle" :size="16" /> WhatsApp</a>
                    </div>
                </div>
                @auth
                    <a href="{{ route('admin.posts.edit', $post) }}" class="btn btn-outline btn-block ie-exit"><x-admin.icon name="pencil" :size="16" /> Editar esta entrada</a>
                @endauth
                <a href="{{ route('blog.index') }}" class="link-arrow"><x-admin.icon name="arrow-left" :size="15" /> {{ texto('textos.volver_blog', 'Volver al blog') }}</a>
            </aside>
        </div>
    </section>

    @if ($related->isNotEmpty())
        <section class="section section-sand section-tight">
            <div class="container">
                <header class="section-head reveal">
                    <span class="eyebrow">{{ texto('textos.sigue_leyendo', 'Sigue leyendo') }}</span>
                    <h2>{{ texto('textos.otras_novedades', 'Otras novedades') }}</h2>
                </header>
                <div class="post-grid">
                    @foreach ($related as $item)
                        @include('site.blog.card', ['post' => $item, 'featured' => false])
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
