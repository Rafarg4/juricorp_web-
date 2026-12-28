@extends('site.layouts.app')

@section('title', content('nosotros.portada_titulo', 'Nosotros').' · '.content('general.nombre_sitio', config('app.name')))
@section('description', content('nosotros.portada_subtitulo'))

@php
    // "Nombre | Cargo" por línea
    $team = array_map(function ($line) {
        [$name, $role] = array_pad(array_map('trim', explode('|', $line, 2)), 2, '');
        $initials = collect(preg_split('/\s+/', preg_replace('/^(Abg|Dr|Dra|Lic|Prof)\.?\s+/i', '', $name)))
            ->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');

        return compact('name', 'role', 'initials');
    }, content_lines('nosotros.equipo'));
@endphp

@section('content')
    @include('site.partials.page-hero', ['prefix' => 'nosotros'])

    <section class="section">
        <div class="container about-grid">
            <div class="about-media reveal">
                @if (content('nosotros.imagen'))
                    <img src="{{ content('nosotros.imagen') }}" alt="" {{ editable('nosotros.imagen') }}>
                @endif
                @if (content('portada.anios'))
                    <div class="hero-badge">
                        <strong>{{ content('portada.anios') }}</strong>
                        <span>{{ content('portada.anios_texto') }}</span>
                    </div>
                @endif
            </div>
            <div class="about-content reveal">
                <h2 {{ editable('nosotros.titulo') }}>{{ content('nosotros.titulo') }}</h2>
                <div class="prose" {{ editable('nosotros.texto', modal: true) }}>{{ content_md('nosotros.texto') }}</div>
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
                    @foreach (content_lines('nosotros.valores') as $value)
                        <li>{{ $value }}</li>
                    @endforeach
                </ul>
            </article>
        </div>
    </section>

    <section class="section section-sand" id="equipo">
        <div class="container">
            <header class="section-head reveal">
                <span class="eyebrow">{{ texto('nosotros.equipo_etiqueta', 'Equipo') }}</span>
                <h2 {{ editable('nosotros.equipo_titulo') }}>{{ content('nosotros.equipo_titulo') }}</h2>
                @if (content('nosotros.equipo_texto'))<p {{ editable('nosotros.equipo_texto') }}>{{ content('nosotros.equipo_texto') }}</p>@endif
            </header>
            <div class="team-grid" {{ editable('nosotros.equipo', modal: true) }}>
                @foreach ($team as $member)
                    <article class="team-card reveal">
                        <span class="team-avatar" aria-hidden="true">{{ $member['initials'] }}</span>
                        <h3>{{ $member['name'] }}</h3>
                        @if ($member['role'])<p>{{ $member['role'] }}</p>@endif
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    @include('site.partials.cta', ['prefix' => 'nosotros'])
    @include('site.partials.contact')
@endsection
