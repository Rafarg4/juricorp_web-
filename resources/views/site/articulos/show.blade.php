@extends('site.layouts.app')

@section('title', \Illuminate\Support\Str::limit($articulo->nombre, 70).' · '.content('general.nombre_sitio', config('app.name')))
@section('description', $articulo->resumen(160))

@push('head')
    <meta property="og:type" content="article">
    <link rel="canonical" href="{{ $articulo->url() }}">
@endpush

@section('content')
    <section class="page-hero post-hero">
        @if (content('articulos.portada_imagen'))
            <img class="page-hero-img" src="{{ content('articulos.portada_imagen') }}" alt="">
        @endif
        <div class="page-hero-overlay"></div>
        <div class="container page-hero-content">
            <nav class="breadcrumb" aria-label="Ruta">
                <a href="{{ route('home') }}">Inicio</a>
                <x-admin.icon name="chevron-right" :size="14" />
                <a href="{{ route('articulos.index') }}">{{ content('articulos.portada_titulo', 'Artículos jurídicos') }}</a>
            </nav>
            <h1 class="page-title articulo-title">{{ $articulo->nombre }}</h1>
            <div class="post-meta post-meta-light">
                @if ($articulo->abogado)<span><x-admin.icon name="user" :size="15" /> {{ $articulo->abogado }}</span>@endif
                @if ($articulo->fecha)<span><x-admin.icon name="clock" :size="15" /> {{ $articulo->fecha->translatedFormat('j \d\e F, Y') }}</span>@endif
                @if ($articulo->totalComentarios > 0)
                    <span>@include('site.articulos.stars', ['valor' => $articulo->promedio, 'size' => 15]) {{ number_format($articulo->promedio, 1, ',', '') }} · {{ $articulo->totalComentarios }} {{ $articulo->totalComentarios === 1 ? 'opinión' : 'opiniones' }}</span>
                @endif
            </div>
        </div>
    </section>

    <section class="section section-tight">
        <div class="container post-layout">
            <div>
                <article class="prose">
                    @foreach ($articulo->parrafos() as $parrafo)
                        @if ($loop->first && $loop->count > 1)
                            <p class="prose-lead">{{ $parrafo }}</p>
                        @else
                            <p>{{ $parrafo }}</p>
                        @endif
                    @endforeach

                    @if ($articulo->documentoUrl)
                        <a href="{{ $articulo->documentoUrl }}" class="articulo-download" target="_blank" rel="noopener">
                            <span class="doc-icon"><x-admin.icon name="file-text" :size="26" /></span>
                            <span>
                                <strong>{{ texto('articulos.documento_titulo', 'Leer el artículo completo') }}</strong>
                                <small>Documento{{ $articulo->documentoTipo() ? ' '.$articulo->documentoTipo() : '' }} · se abre en una pestaña nueva</small>
                            </span>
                            <x-admin.icon name="download" :size="20" />
                        </a>
                    @endif
                </article>

                {{-- ───── Comentarios ───── --}}
                <section class="comentarios" id="comentarios" aria-labelledby="comentarios-titulo">
                    <h2 id="comentarios-titulo">{{ texto('articulos.opiniones_titulo', 'Opiniones') }} <span class="muted">({{ $comentarios->count() }})</span></h2>

                    @forelse ($comentarios as $c)
                        <article class="comentario">
                            <span class="comentario-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($c->autor, 0, 1)) }}</span>
                            <div>
                                <header>
                                    <strong>{{ $c->autor }}</strong>
                                    @if ($c->calificacion)@include('site.articulos.stars', ['valor' => $c->calificacion, 'size' => 14])@endif
                                    @if ($c->fecha)<time class="muted" datetime="{{ $c->fecha->toDateString() }}">{{ $c->fecha->translatedFormat('j \d\e F, Y') }}</time>@endif
                                </header>
                                <p>{{ $c->comentario }}</p>
                            </div>
                        </article>
                    @empty
                        <p class="muted">{{ texto('articulos.opiniones_vacio', 'Todavía no hay opiniones. Sea el primero en comentar.') }}</p>
                    @endforelse

                    <div class="comentario-form-card">
                        <h3>{{ texto('articulos.form_titulo', 'Deje su opinión') }}</h3>

                        @if (session('comentario_ok'))
                            <div class="form-success-box" role="status">
                                <x-admin.icon name="check-circle" :size="20" />
                                <div><strong>{{ texto('articulos.ok_titulo', '¡Gracias por su opinión!') }}</strong><br>{{ texto('articulos.ok_texto', 'Su comentario fue enviado.') }}</div>
                            </div>
                        @endif
                        @if (session('comentario_error'))
                            <p class="form-error" role="alert"><x-admin.icon name="alert-circle" :size="15" /> {{ session('comentario_error') }}</p>
                        @endif

                        <form method="POST" action="{{ route('articulos.comentar', $articulo->id) }}" class="contact-form" novalidate>
                            @csrf
                            <div class="hp" aria-hidden="true"><label>No completar <input type="text" name="zx_confirmacion" value="" tabindex="-1" autocomplete="one-time-code" data-lpignore="true" data-1p-ignore data-form-type="other"></label></div>

                            <fieldset class="rating-input">
                                <legend>{{ texto('articulos.form_calificacion', 'Calificación') }}</legend>
                                <div class="rating-input-stars">
                                    @for ($i = 5; $i >= 1; $i--)
                                        <input type="radio" id="cal-{{ $i }}" name="calificacion" value="{{ $i }}" @checked((int) old('calificacion') === $i)>
                                        <label for="cal-{{ $i }}" title="{{ $i }} de 5"><x-admin.icon name="star" :size="26" /><span class="sr-only">{{ $i }} {{ $i === 1 ? 'estrella' : 'estrellas' }}</span></label>
                                    @endfor
                                </div>
                                @error('calificacion', 'comentario')<span class="form-error">{{ $message }}</span>@enderror
                            </fieldset>

                            <div class="form-field">
                                <label for="com-autor">{{ texto('articulos.form_nombre', 'Nombre') }}</label>
                                <input type="text" id="com-autor" name="autor" maxlength="120" required autocomplete="name" value="{{ old('autor') }}" @class(['invalid' => $errors->comentario->has('autor')])>
                                @error('autor', 'comentario')<span class="form-error">{{ $message }}</span>@enderror
                            </div>
                            <div class="form-field">
                                <label for="com-texto">{{ texto('articulos.form_comentario', 'Comentario') }}</label>
                                <textarea id="com-texto" name="comentario" rows="4" maxlength="5000" required @class(['invalid' => $errors->comentario->has('comentario')])>{{ old('comentario') }}</textarea>
                                @error('comentario', 'comentario')<span class="form-error">{{ $message }}</span>@enderror
                            </div>
                            <div>
                                <button type="submit" class="btn btn-primary"><x-admin.icon name="send" :size="17" /> {{ texto('articulos.form_boton', 'Enviar opinión') }}</button>
                            </div>
                            <p class="form-note"><x-admin.icon name="lock" :size="14" /> {{ texto('articulos.form_nota', 'Su nombre y comentario serán públicos. No incluya datos de casos personales.') }}</p>
                        </form>
                    </div>
                </section>
            </div>

            <aside class="post-aside">
                @if ($articulo->documentoUrl)
                    <a href="{{ $articulo->documentoUrl }}" class="btn btn-primary btn-block" target="_blank" rel="noopener"><x-admin.icon name="download" :size="17" /> {{ texto('articulos.documento_boton', 'Descargar documento') }}</a>
                @endif
                <div class="share-card">
                    <h3>{{ texto('textos.compartir', 'Compartir') }}</h3>
                    <div class="social-buttons">
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($articulo->url()) }}" target="_blank" rel="noopener" class="social-btn fb"><x-admin.icon name="facebook" :size="16" /> Facebook</a>
                        <a href="https://wa.me/?text={{ urlencode(\Illuminate\Support\Str::limit($articulo->nombre, 120).' '.$articulo->url()) }}" target="_blank" rel="noopener" class="social-btn wa"><x-admin.icon name="message-circle" :size="16" /> WhatsApp</a>
                    </div>
                </div>
                <div class="aside-cta">
                    <h3>{{ texto('articulos.cta_titulo', '¿Necesita asesoramiento?') }}</h3>
                    <p>{{ texto('articulos.cta_texto', 'Consulte su caso con nuestros profesionales.') }}</p>
                    <a href="#contacto" class="btn btn-light btn-block">{{ texto('articulos.cta_boton', 'Consultar') }}</a>
                </div>
                <a href="{{ route('articulos.index') }}" class="link-arrow"><x-admin.icon name="arrow-left" :size="15" /> {{ texto('articulos.volver', 'Volver a artículos') }}</a>
            </aside>
        </div>
    </section>

    @if ($otros->isNotEmpty())
        <section class="section section-sand section-tight">
            <div class="container">
                <header class="section-head reveal">
                    <span class="eyebrow">{{ texto('textos.sigue_leyendo', 'Sigue leyendo') }}</span>
                    <h2>{{ texto('articulos.otros', 'Otros artículos') }}</h2>
                </header>
                <div class="articulo-grid">
                    @foreach ($otros as $item)
                        @include('site.articulos.card', ['articulo' => $item])
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @include('site.partials.contact')
@endsection
