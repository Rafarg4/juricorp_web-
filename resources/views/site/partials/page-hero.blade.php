{{--
    Portada de página interna. Usa los campos {prefix}.portada_imagen / _etiqueta / _titulo / _subtitulo
    Uso: @include('site.partials.page-hero', ['prefix' => 'lc'])
--}}
<section class="page-hero">
    @if (content("$prefix.portada_imagen"))
        <img class="page-hero-img" src="{{ content("$prefix.portada_imagen") }}" alt="" {{ editable("$prefix.portada_imagen") }}>
    @endif
    <div class="page-hero-overlay"></div>
    <div class="container page-hero-content">
        <nav class="breadcrumb" aria-label="Ruta">
            <a href="{{ route('home') }}">Inicio</a>
            <x-admin.icon name="chevron-right" :size="14" />
            <span>{{ content("$prefix.portada_titulo") }}</span>
        </nav>
        @if (content("$prefix.portada_etiqueta"))
            <span class="eyebrow eyebrow-light"><span {{ editable("$prefix.portada_etiqueta") }}>{{ content("$prefix.portada_etiqueta") }}</span></span>
        @endif
        <h1 class="page-title" {{ editable("$prefix.portada_titulo") }}>{{ content("$prefix.portada_titulo") }}</h1>
        @if (content("$prefix.portada_subtitulo"))
            <p class="page-subtitle" {{ editable("$prefix.portada_subtitulo") }}>{{ content("$prefix.portada_subtitulo") }}</p>
        @endif
    </div>
</section>
