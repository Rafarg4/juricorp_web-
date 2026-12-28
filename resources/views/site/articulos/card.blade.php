{{-- Tarjeta de artículo jurídico. Variables: $articulo (App\Support\Articulo) --}}
<article class="articulo-card reveal">
    <div class="articulo-card-top">
        <span class="articulo-tag"><x-admin.icon name="scale" :size="14" /> {{ texto('articulos.etiqueta_tarjeta', 'Artículo jurídico') }}</span>
        @if ($articulo->documentoTipo())
            <span class="articulo-doc-tag" title="Incluye documento para descargar"><x-admin.icon name="file-text" :size="14" /> {{ $articulo->documentoTipo() }}</span>
        @endif
    </div>

    <h3><a href="{{ $articulo->url() }}">{{ $articulo->nombre }}</a></h3>

    <div class="post-meta">
        @if ($articulo->abogado)<span><x-admin.icon name="user" :size="14" /> {{ $articulo->abogado }}</span>@endif
        @if ($articulo->fecha)<span><x-admin.icon name="clock" :size="14" /> {{ $articulo->fecha->translatedFormat('j \d\e F, Y') }}</span>@endif
    </div>

    <p>{{ $articulo->resumen() }}</p>

    <div class="articulo-card-foot">
        <span class="articulo-rating">
            @if ($articulo->totalComentarios > 0)
                @include('site.articulos.stars', ['valor' => $articulo->promedio, 'size' => 15])
                <span>{{ $articulo->totalComentarios }} {{ $articulo->totalComentarios === 1 ? 'opinión' : 'opiniones' }}</span>
            @else
                <span class="muted">{{ texto('articulos.sin_opiniones', 'Sin opiniones aún') }}</span>
            @endif
        </span>
        <a href="{{ $articulo->url() }}" class="link-arrow">{{ texto('articulos.leer', 'Leer') }} <x-admin.icon name="arrow-right" :size="15" /></a>
    </div>
</article>
