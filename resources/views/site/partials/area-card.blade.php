{{-- Tarjeta de área de práctica. Variable: $area --}}
<a href="{{ $area->url() }}" class="area-card reveal">
    <span class="area-card-media">
        @if ($area->imageUrl())
            <img src="{{ $area->imageUrl() }}" alt="" loading="lazy">
        @else
            <span class="area-card-icon"><x-admin.icon name="scale" :size="38" /></span>
        @endif
    </span>
    <span class="area-card-body">
        <h3>{{ $area->title }}</h3>
        <p>{{ $area->summary(130) }}</p>
        <span class="link-arrow">{{ texto('textos.ver_mas', 'Ver más') }} <x-admin.icon name="arrow-right" :size="15" /></span>
    </span>
</a>
