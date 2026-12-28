@extends('site.layouts.app')

@php
    $whatsapp = preg_replace('/\D/', '', (string) content('general.whatsapp'));
    $waLink = $whatsapp ? 'https://wa.me/'.$whatsapp.'?text='.rawurlencode((string) content('residencia.whatsapp_mensaje')) : null;
    $iconos = ['award', 'briefcase', 'globe', 'users', 'shield-check', 'scale'];
@endphp

@section('title', content('residencia.portada_titulo', 'Residencia Legal y Fiscal').' · '.content('general.nombre_sitio', config('app.name')))
@section('description', content('residencia.portada_subtitulo'))

@section('content')
    @include('site.partials.page-hero', ['prefix' => 'residencia'])

    {{-- Presentación + botones --}}
    <section class="section section-tight">
        <div class="container residencia-intro reveal">
            <p class="prose-lead" {{ editable('residencia.intro') }}>{{ content('residencia.intro') }}</p>
            <div class="residencia-intro-actions">
                <a href="#diagnostico" class="btn btn-primary btn-lg"><span {{ editable('residencia.boton') }}>{{ content('residencia.boton', 'Solicitar diagnóstico') }}</span> <x-admin.icon name="arrow-right" :size="18" /></a>
                @if ($waLink)
                    <a href="{{ $waLink }}" class="btn btn-outline btn-lg" target="_blank" rel="noopener"><x-admin.icon name="message-circle" :size="18" /> WhatsApp</a>
                @endif
            </div>
        </div>
    </section>

    {{-- Servicios --}}
    @if ($servicios->isNotEmpty())
        <section class="section section-sand">
            <div class="container">
                <header class="section-head reveal">
                    <h2 {{ editable('residencia.servicios_titulo') }}>{{ content('residencia.servicios_titulo') }}</h2>
                    <p {{ editable('residencia.servicios_texto') }}>{{ content('residencia.servicios_texto') }}</p>
                </header>
                <div class="residencia-servicios" {{ editable('residencia.servicios', modal: true) }}>
                    @foreach ($servicios as $s)
                        <article class="residencia-servicio reveal">
                            <span class="mvv-icon"><x-admin.icon :name="$iconos[$loop->index % count($iconos)]" :size="24" /></span>
                            <h3>{{ $s->titulo }}</h3>
                            @if ($s->texto)<p>{{ $s->texto }}</p>@endif
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Proceso --}}
    @if ($pasos)
        <section class="section">
            <div class="container">
                <header class="section-head reveal">
                    <span class="eyebrow">{{ texto('residencia.pasos_etiqueta', 'Cómo trabajamos') }}</span>
                    <h2 {{ editable('residencia.pasos_titulo') }}>{{ content('residencia.pasos_titulo') }}</h2>
                </header>
                <ol class="residencia-pasos reveal" {{ editable('residencia.pasos', modal: true) }}>
                    @foreach ($pasos as $paso)
                        <li><span class="residencia-paso-num">{{ $loop->iteration }}</span><span>{{ $paso }}</span></li>
                    @endforeach
                </ol>
                <div class="residencia-pasos-foot reveal">
                    <p {{ editable('residencia.duracion') }}><x-admin.icon name="clock" :size="17" /> {{ content('residencia.duracion') }}</p>
                    @if (content('residencia.guia'))
                        <a href="{{ content('residencia.guia') }}" class="btn btn-outline" target="_blank" rel="noopener" {{ editable('residencia.guia') }}><x-admin.icon name="download" :size="17" /> <span {{ editable('residencia.guia_boton') }}>{{ content('residencia.guia_boton', 'Descargar guía en PDF') }}</span></a>
                    @elseif (edit_mode())
                        <span class="ie-btn" {{ editable('residencia.guia') }}>+ Subir guía en PDF</span>
                    @endif
                </div>
            </div>
        </section>
    @endif

    {{-- Por qué elegirnos + asesora --}}
    <section class="section section-sand">
        <div class="container residencia-razones-grid">
            <div class="reveal">
                <h2 {{ editable('residencia.razones_titulo') }}>{{ content('residencia.razones_titulo') }}</h2>
                <ul class="plan-list residencia-razones" {{ editable('residencia.razones', modal: true) }}>
                    @foreach ($razones as $razon)
                        <li><x-admin.icon name="check-circle" :size="20" /> {{ $razon }}</li>
                    @endforeach
                </ul>
                <p class="residencia-idiomas"><x-admin.icon name="globe" :size="20" /> <span><strong {{ editable('residencia.idiomas') }}>{{ content('residencia.idiomas') }}</strong><br><span {{ editable('residencia.idiomas_texto') }}>{{ content('residencia.idiomas_texto') }}</span></span></p>
            </div>

            @if (content('residencia.asesora_nombre'))
                <figure class="residencia-asesora reveal">
                    @if (content('residencia.asesora_foto'))
                        <img src="{{ content('residencia.asesora_foto') }}" alt="{{ content('residencia.asesora_nombre') }}" class="residencia-asesora-foto" loading="lazy" {{ editable('residencia.asesora_foto') }}>
                    @else
                        <span class="team-avatar" {{ editable('residencia.asesora_foto') }}>{{ mb_substr(content('residencia.asesora_nombre'), 0, 1) }}</span>
                    @endif
                    <blockquote lang="de" {{ editable('residencia.asesora_cita') }}>“{{ content('residencia.asesora_cita') }}”</blockquote>
                    <figcaption>
                        <strong {{ editable('residencia.asesora_nombre') }}>{{ content('residencia.asesora_nombre') }}</strong>
                        <span {{ editable('residencia.asesora_cargo') }}>{{ content('residencia.asesora_cargo') }}</span>
                    </figcaption>
                </figure>
            @endif
        </div>
    </section>

    {{-- Formulario de diagnóstico --}}
    <section class="section" id="diagnostico">
        <div class="container residencia-form-grid">
            <div class="contact-form-card reveal">
                <span class="eyebrow">{{ texto('residencia.form_etiqueta', 'Diagnóstico gratuito') }}</span>
                <h2 {{ editable('residencia.form_titulo') }}>{{ content('residencia.form_titulo') }}</h2>
                <p class="muted" {{ editable('residencia.form_texto') }}>{{ content('residencia.form_texto') }}</p>

                @if (session('residencia_ok'))
                    <div class="form-success-box" role="status">
                        <x-admin.icon name="check-circle" :size="22" />
                        <div><strong>{{ texto('residencia.ok_titulo', '¡Solicitud enviada!') }}</strong><br>{{ texto('residencia.ok_texto', 'Nos pondremos en contacto a la brevedad.') }}</div>
                    </div>
                @else
                    <form method="POST" action="{{ route('residencia.store') }}" class="contact-form" novalidate>
                        @csrf
                        <div class="hp" aria-hidden="true"><label>No completar <input type="text" name="zx_confirmacion" value="" tabindex="-1" autocomplete="one-time-code" data-lpignore="true" data-1p-ignore data-form-type="other"></label></div>

                        <div class="form-row">
                            <div class="form-field">
                                <label for="r-nombre">{{ texto('residencia.campo_nombre', 'Nombre completo') }}</label>
                                <input type="text" id="r-nombre" name="nombre" maxlength="120" required autocomplete="name" value="{{ old('nombre') }}" @class(['invalid' => $errors->residencia->has('nombre')])>
                                @error('nombre', 'residencia')<span class="form-error">{{ $message }}</span>@enderror
                            </div>
                            <div class="form-field">
                                <label for="r-pais">{{ texto('residencia.campo_pais', 'País de origen') }}</label>
                                <input type="text" id="r-pais" name="pais" maxlength="80" required autocomplete="country-name" value="{{ old('pais') }}" @class(['invalid' => $errors->residencia->has('pais')])>
                                @error('pais', 'residencia')<span class="form-error">{{ $message }}</span>@enderror
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-field">
                                <label for="r-email">{{ texto('residencia.campo_email', 'Email') }}</label>
                                <input type="email" id="r-email" name="email" maxlength="255" required autocomplete="email" value="{{ old('email') }}" @class(['invalid' => $errors->residencia->has('email')])>
                                @error('email', 'residencia')<span class="form-error">{{ $message }}</span>@enderror
                            </div>
                            <div class="form-field">
                                <label for="r-telefono">{{ texto('residencia.campo_telefono', 'Teléfono / WhatsApp') }}</label>
                                <input type="tel" id="r-telefono" name="telefono" maxlength="50" required autocomplete="tel" value="{{ old('telefono') }}" @class(['invalid' => $errors->residencia->has('telefono')])>
                                @error('telefono', 'residencia')<span class="form-error">{{ $message }}</span>@enderror
                            </div>
                        </div>
                        <div class="form-field">
                            <label for="r-motivo">{{ texto('residencia.campo_motivo', 'Motivo del contacto') }}</label>
                            <select id="r-motivo" name="motivo" required @class(['invalid' => $errors->residencia->has('motivo')])>
                                <option value="">{{ content('residencia.campo_motivo_vacio', 'Seleccioná una opción') ?: 'Seleccioná una opción' }}</option>
                                @foreach ($motivos as $motivo)
                                    <option value="{{ $motivo }}" @selected(old('motivo') === $motivo)>{{ $motivo }}</option>
                                @endforeach
                            </select>
                            @error('motivo', 'residencia')<span class="form-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="form-field">
                            <label for="r-mensaje">{{ texto('residencia.campo_mensaje', 'Mensaje') }} <span class="optional">(opcional)</span></label>
                            <textarea id="r-mensaje" name="mensaje" rows="4" maxlength="5000">{{ old('mensaje') }}</textarea>
                            @error('mensaje', 'residencia')<span class="form-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="form-check">
                            <input type="checkbox" id="r-consentimiento" name="consentimiento" value="1" @checked(old('consentimiento'))>
                            <label for="r-consentimiento">{{ texto('residencia.consentimiento', 'Acepto que mis datos se usen para responder esta solicitud.') }} <span class="muted" {{ editable('residencia.privacidad') }}>{{ content('residencia.privacidad') }}</span></label>
                        </div>
                        @error('consentimiento', 'residencia')<span class="form-error">{{ $message }}</span>@enderror
                        <button type="submit" class="btn btn-primary btn-lg btn-block"><x-admin.icon name="send" :size="18" /> {{ texto('residencia.form_boton', 'Enviar solicitud') }}</button>
                    </form>
                @endif
            </div>

            <aside class="aside-cta residencia-wa reveal">
                <x-admin.icon name="message-circle" :size="30" />
                <h3 {{ editable('residencia.whatsapp_titulo') }}>{{ content('residencia.whatsapp_titulo') }}</h3>
                <p {{ editable('residencia.whatsapp_texto') }}>{{ content('residencia.whatsapp_texto') }}</p>
                @if ($waLink)
                    <a href="{{ $waLink }}" class="btn btn-light btn-block" target="_blank" rel="noopener">{{ texto('residencia.whatsapp_boton', 'Contactar por WhatsApp') }}</a>
                @endif
                @foreach (preg_split('/\s*[–—,\-\/]\s*(?=\d)/u', (string) content('contacto.telefonos'), -1, PREG_SPLIT_NO_EMPTY) as $phone)
                    <a href="tel:{{ tel_href($phone) }}" class="aside-phone"><x-admin.icon name="phone" :size="16" /> {{ trim($phone) }}</a>
                @endforeach
            </aside>
        </div>
    </section>
@endsection
