@extends('site.layouts.app')

@php
    $values = content_lines('nosotros.valores');
@endphp

@section('content')
    {{-- ═══════════════ PORTADA ═══════════════ --}}
    <section class="hero" id="inicio">
        <div class="container hero-grid">
            <div class="hero-content">
                @if (content('portada.etiqueta'))
                    <span class="eyebrow reveal"><span {{ editable('portada.etiqueta') }}>{{ content('portada.etiqueta') }}</span></span>
                @endif
                <h1 class="hero-title reveal" {{ editable('portada.titulo') }}>{{ content('portada.titulo', content('general.nombre_sitio')) }}</h1>
                @if (content('portada.subtitulo'))
                    <p class="hero-subtitle reveal" {{ editable('portada.subtitulo') }}>{{ content('portada.subtitulo') }}</p>
                @endif
                <div class="hero-actions reveal">
                    @if (content('portada.boton_texto'))
                        <a href="{{ content('portada.boton_enlace', '#contacto') }}" class="btn btn-primary btn-lg" {{ editable_link('portada.boton_enlace') }}>
                            <span {{ editable('portada.boton_texto') }}>{{ content('portada.boton_texto') }}</span> <x-admin.icon name="arrow-right" :size="18" />
                        </a>
                    @endif
                    @if (content('portada.boton2_texto'))
                        <a href="{{ content('portada.boton2_enlace', '#areas') }}" class="btn btn-outline btn-lg" {{ editable_link('portada.boton2_enlace') }}><span {{ editable('portada.boton2_texto') }}>{{ content('portada.boton2_texto') }}</span></a>
                    @endif
                </div>
                @php $garantias = array_slice(content_lines('portada.garantias', "Confidencialidad\nÉtica profesional\nAtención personalizada"), 0, 6); $iconosGarantia = ['shield-check', 'scale', 'clock', 'award', 'heart', 'users']; @endphp
                @if ($garantias || edit_mode())
                    <ul class="hero-trust reveal" {{ editable('portada.garantias', modal: true) }}>
                        @foreach ($garantias as $garantia)
                            <li><x-admin.icon :name="$iconosGarantia[$loop->index]" :size="18" /> {{ $garantia }}</li>
                        @endforeach
                        @if (! $garantias)<li>+ Agregar garantías</li>@endif
                    </ul>
                @endif
            </div>

            <div class="hero-media reveal">
                @if (content('portada.imagen'))
                    <img src="{{ content('portada.imagen') }}" alt="Oficinas de {{ content('general.nombre_sitio') }}" {{ editable('portada.imagen') }}>
                @endif
                @if (content('portada.anios'))
                    <div class="hero-badge">
                        <strong {{ editable('portada.anios') }}>{{ content('portada.anios') }}</strong>
                        <span {{ editable('portada.anios_texto') }}>{{ content('portada.anios_texto') }}</span>
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- ═══════════════ ÁREAS ═══════════════ --}}
    <section class="section section-sand" id="areas">
        <div class="container">
            <header class="section-head reveal">
                <span class="eyebrow" {{ editable('inicio.areas_etiqueta') }}>{{ content('inicio.areas_etiqueta') }}</span>
                <h2 {{ editable('inicio.areas_titulo') }}>{{ content('inicio.areas_titulo') }}</h2>
                @if (content('inicio.areas_texto'))<p {{ editable('inicio.areas_texto') }}>{{ content('inicio.areas_texto') }}</p>@endif
            </header>

            @if (edit_mode())
                <div class="ie-gallery-bar" style="margin-bottom:28px">
                    <span>Las áreas se crean, ordenan y editan desde el panel.</span>
                    <a href="{{ route('admin.areas.index') }}" class="ie-btn ie-btn-dark ie-exit">Gestionar áreas</a>
                </div>
            @endif

            {{-- Agrupadas por su «grupo» (Penal y empresas, Prevención…); sin grupo, una sola grilla. --}}
            @foreach (\App\Models\Area::agrupar($areas) as $grupo => $lista)
                <div class="area-group">
                    @if ($grupo !== '')<h3 class="area-group-title reveal">{{ $grupo }}</h3>@endif
                    <div class="area-grid">
                        @foreach ($lista as $area)
                            @include('site.partials.area-card', ['area' => $area])
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- ═══════════════ SECTORES ═══════════════ --}}
    @php $sectores = content_sectores('inicio.sectores'); @endphp
    @if ($sectores || edit_mode())
        <section class="section section-tight" id="sectores">
            <div class="container">
                <header class="section-head reveal">
                    <span class="eyebrow" {{ editable('inicio.sectores_etiqueta') }}>{{ content('inicio.sectores_etiqueta', 'Sectores económicos') }}</span>
                    <h2 {{ editable('inicio.sectores_titulo') }}>{{ content('inicio.sectores_titulo', 'Sectores que atendemos') }}</h2>
                    @if (content('inicio.sectores_texto'))<p {{ editable('inicio.sectores_texto') }}>{{ content('inicio.sectores_texto') }}</p>@endif
                </header>
                <ul class="sector-grid" {{ editable('inicio.sectores', modal: true) }}>
                    @foreach ($sectores as $sector)
                        <li class="sector reveal">
                            @if ($sector['url'] && ! edit_mode())
                                <a href="{{ $sector['url'] }}"><strong>{{ $sector['nombre'] }}</strong><span>{{ $sector['texto'] }}</span><x-admin.icon name="arrow-right" :size="15" /></a>
                            @else
                                <div><strong>{{ $sector['nombre'] }}</strong><span>{{ $sector['texto'] }}</span></div>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    {{-- ═══════════════ NOSOTROS ═══════════════ --}}
    <section class="section" id="nosotros">
        <div class="container about-grid">
            <div class="about-media reveal">
                @if (content('nosotros.imagen'))
                    <img src="{{ content('nosotros.imagen') }}" alt="" loading="lazy" {{ editable('nosotros.imagen') }}>
                @endif
            </div>
            <div class="about-content reveal">
                <span class="eyebrow" {{ editable('inicio.nosotros_etiqueta') }}>{{ content('inicio.nosotros_etiqueta') }}</span>
                <h2 {{ editable('nosotros.titulo') }}>{{ content('nosotros.titulo') }}</h2>
                <div class="prose" {{ editable('nosotros.texto', modal: true) }}>{{ content_md('nosotros.texto') }}</div>
                <a href="{{ route('nosotros') }}" class="btn btn-primary">{{ texto('inicio.nosotros_boton', 'Conozca al equipo') }} <x-admin.icon name="arrow-right" :size="18" /></a>
            </div>
        </div>

        <div class="container mvv-grid">
            <article class="mvv-card reveal">
                <span class="mvv-icon"><x-admin.icon name="target" :size="26" /></span>
                <h3>{{ texto('nosotros.mision_titulo', 'Misión') }}</h3>
                <p {{ editable('nosotros.mision') }}>{{ content('nosotros.mision') }}</p>
            </article>
            <article class="mvv-card reveal">
                <span class="mvv-icon"><x-admin.icon name="eye" :size="26" /></span>
                <h3>{{ texto('nosotros.vision_titulo', 'Visión') }}</h3>
                <p {{ editable('nosotros.vision') }}>{{ content('nosotros.vision') }}</p>
            </article>
            <article class="mvv-card reveal">
                <span class="mvv-icon"><x-admin.icon name="award" :size="26" /></span>
                <h3>{{ texto('nosotros.valores_titulo', 'Valores') }}</h3>
                <ul class="tag-list" {{ editable('nosotros.valores', modal: true) }}>
                    @foreach ($values as $value)
                        <li>{{ $value }}</li>
                    @endforeach
                </ul>
            </article>
        </div>
    </section>

    {{-- ═══════════════ BLOG ═══════════════ --}}
    @if ($posts->isNotEmpty())
        <section class="section" id="blog">
            <div class="container">
                <header class="section-head section-head-row reveal">
                    <div>
                        <span class="eyebrow" {{ editable('inicio.blog_etiqueta') }}>{{ content('inicio.blog_etiqueta') }}</span>
                        <h2 {{ editable('inicio.blog_titulo') }}>{{ content('inicio.blog_titulo') }}</h2>
                    </div>
                    <a href="{{ route('blog.index') }}" class="link-arrow">{{ texto('inicio.blog_enlace', 'Ver todo el blog') }} <x-admin.icon name="arrow-right" :size="15" /></a>
                </header>
                <div class="post-grid post-grid-3">
                    @foreach ($posts as $post)
                        @include('site.blog.card', ['post' => $post, 'featured' => false])
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @include('site.partials.contact')
@endsection
