@extends('site.layouts.app')

@section('title', content('medicos.portada_titulo', 'Médicos y odontólogos').' · '.content('general.nombre_sitio', config('app.name')))
@section('description', content('medicos.portada_subtitulo'))

@section('content')
    @include('site.partials.page-hero', ['prefix' => 'medicos'])

    <section class="section">
        <div class="container split-grid">
            <div class="reveal">
                @if (content('medicos.banner'))
                    <img class="rounded-img" src="{{ content('medicos.banner') }}" alt="" loading="lazy" {{ editable('medicos.banner') }}>
                @endif
                <div class="prose" {{ editable('medicos.texto', modal: true) }}>{{ content_md('medicos.texto') }}</div>
            </div>
            <aside class="sticky-aside">
                @include('site.partials.plan', ['plan' => 'medicos.plan'])
            </aside>
        </div>
    </section>

    @include('site.partials.contact')
@endsection
