@extends('site.layouts.app')

@section('title', content('blog.portada_titulo', 'Blog').' · '.content('general.nombre_sitio', config('app.name')))
@section('description', content('blog.portada_subtitulo'))

@section('content')
    @include('site.partials.page-hero', ['prefix' => 'blog'])

    <section class="section section-tight">
        <div class="container">
            @if (edit_mode())
                <div class="ie-gallery-bar" style="margin-bottom:28px">
                    <span>Las entradas se escriben y publican desde el panel.</span>
                    <a href="{{ route('admin.posts.create') }}" class="ie-btn ie-btn-dark ie-exit">+ Nueva entrada</a>
                </div>
            @endif

            @if ($posts->isEmpty())
                <div class="blog-empty reveal">
                    <span class="doc-icon"><x-admin.icon name="file-text" :size="30" /></span>
                    <h2>{{ texto('textos.blog_vacio_titulo', 'Todavía no hay publicaciones') }}</h2>
                    <p {{ editable('blog.vacio_texto') }}>{{ content('blog.vacio_texto') }}</p>
                    @if (content('general.facebook'))
                        <a href="{{ content('general.facebook') }}" target="_blank" rel="noopener" class="btn btn-primary"><x-admin.icon name="facebook" :size="18" /> {{ texto('textos.facebook_boton', 'Síganos en Facebook') }}</a>
                    @endif
                </div>
            @else
                <div class="post-grid">
                    @foreach ($posts as $post)
                        @include('site.blog.card', ['post' => $post, 'featured' => $loop->first && $posts->onFirstPage()])
                    @endforeach
                </div>

                @if ($posts->hasPages())
                    <nav class="blog-pagination" aria-label="Páginas">
                        @if ($posts->onFirstPage())
                            <span class="btn btn-outline is-disabled"><x-admin.icon name="chevron-left" :size="16" /> Anteriores</span>
                        @else
                            <a href="{{ $posts->previousPageUrl() }}" class="btn btn-outline"><x-admin.icon name="chevron-left" :size="16" /> Más recientes</a>
                        @endif
                        <span class="muted">Página {{ $posts->currentPage() }} de {{ $posts->lastPage() }}</span>
                        @if ($posts->hasMorePages())
                            <a href="{{ $posts->nextPageUrl() }}" class="btn btn-outline">Anteriores <x-admin.icon name="chevron-right" :size="16" /></a>
                        @else
                            <span class="btn btn-outline is-disabled">Anteriores <x-admin.icon name="chevron-right" :size="16" /></span>
                        @endif
                    </nav>
                @endif
            @endif
        </div>
    </section>

    @include('site.partials.contact')
@endsection
