@extends('site.layouts.app')

@section('title', content('articulos.portada_titulo', 'Artículos jurídicos').' · '.content('general.nombre_sitio', config('app.name')))
@section('description', content('articulos.portada_subtitulo'))

@section('content')
    @include('site.partials.page-hero', ['prefix' => 'articulos'])

    <section class="section section-tight">
        <div class="container">
            @if (edit_mode())
                <div class="ie-gallery-bar" style="margin-bottom:28px">
                    <span>Los artículos se cargan, editan y dan de baja en el sistema JuriCorp (Jurídico → Artículos). Los cambios se ven aquí en un minuto como máximo.</span>
                </div>
            @endif

            @if ($sinConexion)
                <div class="blog-empty reveal">
                    <span class="doc-icon"><x-admin.icon name="alert-circle" :size="30" /></span>
                    <h2>No pudimos cargar los artículos</h2>
                    <p>El sistema de publicaciones no responde en este momento. Intente de nuevo en unos minutos.</p>
                    <a href="{{ route('articulos.index') }}" class="btn btn-primary">Volver a intentar</a>
                </div>
            @elseif ($articulos->isEmpty())
                <div class="blog-empty reveal">
                    <span class="doc-icon"><x-admin.icon name="file-text" :size="30" /></span>
                    <h2>{{ texto('articulos.vacio_titulo', 'Todavía no hay artículos') }}</h2>
                    <p {{ editable('articulos.vacio_texto') }}>{{ content('articulos.vacio_texto') }}</p>
                </div>
            @else
                <div class="articulo-grid">
                    @foreach ($articulos as $articulo)
                        @include('site.articulos.card', ['articulo' => $articulo])
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    @include('site.partials.contact')
@endsection
