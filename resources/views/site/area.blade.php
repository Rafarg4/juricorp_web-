@extends('site.layouts.app')

@section('title', $area->title.' · '.content('general.nombre_sitio', config('app.name')))
@section('description', $area->summary(160))

@push('head')
    @if ($area->imageUrl())<meta property="og:image" content="{{ url($area->imageUrl()) }}">@endif
@endpush

@section('content')
    <section class="page-hero">
        @if ($area->imageUrl())
            <img class="page-hero-img" src="{{ $area->imageUrl() }}" alt="">
        @elseif (content('nosotros.portada_imagen'))
            <img class="page-hero-img" src="{{ content('nosotros.portada_imagen') }}" alt="">
        @endif
        <div class="page-hero-overlay"></div>
        <div class="container page-hero-content">
            <nav class="breadcrumb" aria-label="Ruta">
                <a href="{{ route('home') }}">Inicio</a>
                <x-admin.icon name="chevron-right" :size="14" />
                <a href="{{ route('home') }}#areas">Áreas</a>
                @if ($area->parent)
                    <x-admin.icon name="chevron-right" :size="14" />
                    <a href="{{ $area->parent->url() }}">{{ $area->parent->title }}</a>
                @endif
            </nav>
            @unless ($area->active)
                <span class="status status-light"><span class="dot"></span>Oculta · solo visible para el panel</span>
            @endunless
            <h1 class="page-title">{{ $area->title }}</h1>
            @if ($area->excerpt)<p class="page-subtitle">{{ $area->excerpt }}</p>@endif
        </div>
    </section>

    <section class="section section-tight">
        <div class="container post-layout">
            <div>
                @if (edit_mode())
                    <div class="ie-gallery-bar" style="margin-bottom:24px">
                        <span>El texto de las áreas se edita en el panel.</span>
                        <a href="{{ route('admin.areas.edit', $area) }}" class="ie-btn ie-btn-dark ie-exit"><x-admin.icon name="pencil" :size="14" /> Editar esta área en el panel</a>
                    </div>
                @endif
                <article class="prose">{{ $area->bodyHtml() }}</article>
                <p class="area-cta"><a href="#contacto" class="btn btn-primary btn-lg">{{ texto('areas.cta_boton', 'Solicitar reunión profesional') }} <x-admin.icon name="arrow-right" :size="18" /></a></p>

                @if ($area->children->isNotEmpty())
                    <h2 class="subsection-title">{{ texto('areas.especialidades', 'Especialidades') }}</h2>
                    <div class="area-grid area-grid-2">
                        @foreach ($area->children as $child)
                            @include('site.partials.area-card', ['area' => $child])
                        @endforeach
                    </div>
                @endif
            </div>

            <aside class="post-aside">
                <div class="aside-cta">
                    <span class="mvv-icon"><x-admin.icon name="scale" :size="24" /></span>
                    <h3>{{ texto('areas.cta_titulo', '¿Necesita asesoramiento en :area?', [':area' => mb_strtolower($area->title)]) }}</h3>
                    <p>{{ texto('areas.cta_texto', 'Cuéntenos su caso; le responderemos a la brevedad.') }}</p>
                    <a href="#contacto" class="btn btn-primary btn-block">{{ texto('areas.cta_boton', 'Solicitar reunión profesional') }}</a>
                    @foreach (preg_split('/\s*[–—,\-\/]\s*(?=\d)/u', (string) content('contacto.telefonos'), -1, PREG_SPLIT_NO_EMPTY) as $phone)
                        <a href="tel:{{ tel_href($phone) }}" class="aside-phone"><x-admin.icon name="phone" :size="16" /> {{ trim($phone) }}</a>
                    @endforeach
                </div>

                @if ($others->isNotEmpty())
                    <nav class="aside-list" aria-label="Otras áreas">
                        <h3>{{ texto('areas.otras', 'Otras áreas') }}</h3>
                        @foreach ($others as $other)
                            <a href="{{ $other->url() }}" @class(['active' => $area->parent_id === $other->id])>{{ $other->title }} <x-admin.icon name="chevron-right" :size="15" /></a>
                        @endforeach
                    </nav>
                @endif

                @auth
                    <a href="{{ route('admin.areas.edit', $area) }}" class="btn btn-outline btn-block ie-exit"><x-admin.icon name="pencil" :size="16" /> Editar esta área</a>
                @endauth
            </aside>
        </div>
    </section>

    @include('site.partials.contact')
@endsection
