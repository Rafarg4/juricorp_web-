@extends('site.layouts.app')

@section('title', content('prepago.portada_titulo', 'Servicio jurídico prepago').' · '.content('general.nombre_sitio', config('app.name')))
@section('description', content('prepago.portada_subtitulo'))

@section('content')
    @include('site.partials.page-hero', ['prefix' => 'prepago'])

    <section class="section section-tight">
        <div class="container narrow">
            <div class="prose prose-center reveal" {{ editable('prepago.intro', modal: true) }}>{{ content_md('prepago.intro') }}</div>
        </div>
    </section>

    <section class="section section-sand" id="planes">
        <div class="container">
            <div class="plan-grid plan-grid-2">
                @include('site.partials.plan', ['plan' => 'prepago.plan1', 'showDetail' => true])
                @include('site.partials.plan', ['plan' => 'prepago.plan2', 'showDetail' => true])
            </div>

            @if (content('prepago.condiciones'))
                <div class="conditions reveal">
                    <h3><x-admin.icon name="file-text" :size="20" /> {{ texto('prepago.condiciones_titulo', 'Condiciones') }}</h3>
                    <ul {{ editable('prepago.condiciones', modal: true) }}>
                        @foreach (content_lines('prepago.condiciones') as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (mostrar('prepago.medicos_pregunta'))
                <p class="center muted reveal">{{ texto('prepago.medicos_pregunta', '¿Es médico u odontólogo?') }} <a href="{{ route('medicos') }}">{{ texto('prepago.medicos_enlace', 'Conozca el plan para profesionales de la salud') }}</a>.</p>
            @endif
        </div>
    </section>

    @include('site.partials.contact')
@endsection
