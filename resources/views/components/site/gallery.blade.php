{{--
    Galería editable.
    - variant="carousel" (por defecto): imagen grande + miniaturas.
    - variant="grid": mosaico de fotos.
    Ambas abren el visor a pantalla completa al hacer clic.
    Uso: <x-site.gallery key="cc.jardin_galeria" />  ·  <x-site.gallery key="gal.fotos" variant="grid" />
--}}
@props(['key', 'alt' => '', 'variant' => 'carousel'])
@php($images = content_gallery($key))

@if ($images || edit_mode())
    <div {{ $attributes->merge(['class' => 'gallery gallery--'.$variant]) }} data-gallery data-variant="{{ $variant }}" {{ editable($key) }}>
        @if (! $images)
            <div class="gallery-empty">
                <x-admin.icon name="image" :size="28" />
                <p>Esta galería está vacía.</p>
            </div>
        @elseif ($variant === 'grid')
            <div class="gallery-grid">
                @foreach ($images as $i => $image)
                    <button type="button" class="gallery-tile" data-index="{{ $i }}" data-path="{{ $image['path'] }}" data-src="{{ $image['url'] }}" aria-label="Ver foto {{ $i + 1 }}">
                        <img src="{{ $image['url'] }}" alt="{{ $alt }} {{ $i + 1 }}" loading="lazy">
                        <span class="gallery-tile-zoom"><x-admin.icon name="maximize" :size="18" /></span>
                    </button>
                @endforeach
            </div>
        @else
            <div class="gallery-stage">
                @foreach ($images as $i => $image)
                    <figure @class(['gallery-slide', 'is-active' => $i === 0]) data-src="{{ $image['url'] }}">
                        <img src="{{ $image['url'] }}" alt="{{ $alt }} {{ $i + 1 }}" loading="{{ $i === 0 ? 'eager' : 'lazy' }}">
                    </figure>
                @endforeach

                @if (count($images) > 1)
                    <button type="button" class="gallery-nav prev" aria-label="Anterior"><x-admin.icon name="chevron-left" :size="22" /></button>
                    <button type="button" class="gallery-nav next" aria-label="Siguiente"><x-admin.icon name="chevron-right" :size="22" /></button>
                @endif
                <span class="gallery-counter"><b>1</b> / {{ count($images) }}</span>
                <button type="button" class="gallery-expand" aria-label="Ver en pantalla completa"><x-admin.icon name="maximize" :size="18" /></button>
            </div>

            @if (count($images) > 1 || edit_mode())
                <div class="gallery-thumbs">
                    @foreach ($images as $i => $image)
                        <button type="button" @class(['gallery-thumb', 'is-active' => $i === 0]) data-index="{{ $i }}" data-path="{{ $image['path'] }}" aria-label="Foto {{ $i + 1 }}">
                            <img src="{{ $image['url'] }}" alt="" loading="lazy">
                        </button>
                    @endforeach
                </div>
            @endif
        @endif
    </div>
@endif
