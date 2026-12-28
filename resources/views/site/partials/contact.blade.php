@php
    $phones = preg_split('/\s*[–—,\-\/]\s*(?=\d)/u', (string) content('contacto.telefonos'), -1, PREG_SPLIT_NO_EMPTY);
    $address = content('contacto.direccion');
    $map = content('contacto.mapa');
    $hasContactErrors = $errors->contact->any();
@endphp

{{-- ═══════════════ CONTACTO ═══════════════ --}}
<section class="section contact" id="contacto">
    <div class="container contact-grid">
        <div class="contact-form-card reveal">
            <span class="eyebrow">{{ texto('contacto.etiqueta', 'Contacto') }}</span>
            <h2 {{ editable('contacto.titulo') }}>{{ content('contacto.titulo', 'Escríbanos su consulta') }}</h2>
            @if (content('contacto.subtitulo'))<p class="muted" {{ editable('contacto.subtitulo') }}>{{ content('contacto.subtitulo') }}</p>@endif

            @if (session('contact_ok'))
                <div class="form-success-box">
                    <x-admin.icon name="check-circle" :size="22" />
                    <div>
                        <strong>{{ texto('contacto.ok_titulo', '¡Mensaje enviado!') }}</strong>
                        <p>{{ texto('contacto.ok_texto', 'Gracias por escribirnos, le responderemos a la brevedad.') }}</p>
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('contact.store') }}" class="contact-form" novalidate>
                @csrf
                <div class="hp" aria-hidden="true"><label>No completar <input type="text" name="zx_confirmacion" value="" tabindex="-1" autocomplete="one-time-code" data-lpignore="true" data-1p-ignore data-form-type="other"></label></div>

                <div class="form-row">
                    <div class="form-field">
                        <label for="c-name">{{ texto('contacto.campo_nombre', 'Nombre y apellido') }}</label>
                        <input type="text" id="c-name" name="name" value="{{ old('name') }}" required maxlength="120" autocomplete="name" @class(['invalid' => $errors->contact->has('name')])>
                        @error('name', 'contact')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-field">
                        <label for="c-phone">{{ texto('contacto.campo_telefono', 'Teléfono') }} <span class="optional">(opcional)</span></label>
                        <input type="tel" id="c-phone" name="phone" value="{{ old('phone') }}" maxlength="50" autocomplete="tel" @class(['invalid' => $errors->contact->has('phone')])>
                        @error('phone', 'contact')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-field">
                        <label for="c-email">{{ texto('contacto.campo_email', 'Correo electrónico') }}</label>
                        <input type="email" id="c-email" name="email" value="{{ $hasContactErrors ? old('email') : '' }}" required autocomplete="email" @class(['invalid' => $errors->contact->has('email')])>
                        @error('email', 'contact')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-field">
                        <label for="c-subject">{{ texto('contacto.campo_asunto', 'Asunto') }}</label>
                        <input type="text" id="c-subject" name="subject" value="{{ old('subject') }}" required maxlength="160" @class(['invalid' => $errors->contact->has('subject')])>
                        @error('subject', 'contact')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                </div>
                <div class="form-field">
                    <label for="c-message">{{ texto('contacto.campo_mensaje', 'Su consulta') }} <span class="optional">(opcional)</span></label>
                    <textarea id="c-message" name="message" rows="5" maxlength="5000">{{ old('message') }}</textarea>
                    @error('message', 'contact')<span class="form-error">{{ $message }}</span>@enderror
                </div>
                <button type="submit" class="btn btn-primary btn-lg btn-block">
                    {{ texto('contacto.boton', 'Enviar consulta') }} <x-admin.icon name="send" :size="18" />
                </button>
                <p class="form-note"><x-admin.icon name="lock" :size="14" /> {{ texto('contacto.nota', 'Su consulta es confidencial.') }}</p>
            </form>
        </div>

        <div class="contact-info">
            <div class="info-card reveal">
                <span class="info-icon"><x-admin.icon name="map-pin" :size="22" /></span>
                <div>
                    <h3 {{ editable('contacto.oficina_titulo') }}>{{ content('contacto.oficina_titulo', 'Visítenos') }}</h3>
                    <p {{ editable('contacto.direccion') }}>{{ $address }}</p>
                    @if ($address)
                        <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($map ?: $address) }}" target="_blank" rel="noopener" class="link-arrow">
                            {{ texto('contacto.como_llegar', 'Cómo llegar') }} <x-admin.icon name="arrow-right" :size="15" />
                        </a>
                    @endif
                </div>
            </div>

            <div class="info-card reveal">
                <span class="info-icon"><x-admin.icon name="phone" :size="22" /></span>
                <div>
                    <h3>{{ texto('contacto.telefonos_titulo', 'Teléfonos y correo') }}</h3>
                    <div class="phone-list" {{ editable('contacto.telefonos', modal: true) }}>
                        @foreach ($phones as $phone)
                            <a href="tel:{{ tel_href($phone) }}">{{ trim($phone) }}</a>
                        @endforeach
                    </div>
                    @if (content('contacto.email'))
                        <a href="mailto:{{ content('contacto.email') }}" class="info-email" {{ editable('contacto.email', modal: true) }}>{{ content('contacto.email') }}</a>
                    @endif
                </div>
            </div>

            @if (content('contacto.horario'))
                <div class="info-card reveal">
                    <span class="info-icon"><x-admin.icon name="clock" :size="22" /></span>
                    <div>
                        <h3>{{ texto('contacto.horario_titulo', 'Horario de atención') }}</h3>
                        <p {{ editable('contacto.horario') }}>{{ content('contacto.horario') }}</p>
                    </div>
                </div>
            @endif

            @if ($map)
                <div class="map-card reveal">
                    <iframe src="https://www.google.com/maps?q={{ urlencode($map) }}&output=embed" title="Ubicación en el mapa" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    @if (edit_mode())
                        <button type="button" class="ie-btn map-edit" {{ editable('contacto.mapa', modal: true) }}><x-admin.icon name="map-pin" :size="14" /> Cambiar ubicación</button>
                    @endif
                </div>
            @endif
        </div>
    </div>
</section>

@if ($hasContactErrors)
    @push('scripts')
        <script>document.addEventListener('DOMContentLoaded', function () { document.getElementById('contacto').scrollIntoView(); });</script>
    @endpush
@endif
