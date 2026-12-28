<!DOCTYPE html>
@php
    $editing = edit_mode();
    $siteName = content('general.nombre_sitio', config('app.name'));
    $logo = content('general.logo');
    $logoText = content('general.logo_texto');
    $favicon = content('general.favicon') ?: $logo;
    $whatsapp = preg_replace('/\D/', '', (string) content('general.whatsapp'));
    $socials = array_filter([
        'facebook' => content('general.facebook'),
        'instagram' => content('general.instagram'),
        'linkedin' => content('general.linkedin'),
        'youtube' => content('general.youtube'),
    ]);
    $phones = preg_split('/\s*[–—,\-\/]\s*(?=\d)/u', (string) content('contacto.telefonos'), -1, PREG_SPLIT_NO_EMPTY);
    $navAreas ??= collect();
    $inAreas = request()->routeIs('areas.show');
    $inServices = request()->routeIs('prepago', 'medicos');
@endphp
<html lang="es" @class(['no-js', 'editing' => $editing])>
<head>
    <meta charset="utf-8">
    <script>document.documentElement.classList.remove("no-js")</script>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', $siteName.' · '.content('general.nombre_largo'))</title>
    <meta name="description" content="@yield('description', content('general.descripcion'))">
    <meta property="og:title" content="@yield('title', $siteName)">
    <meta property="og:description" content="@yield('description', content('general.descripcion'))">
    @if (content('portada.imagen'))<meta property="og:image" content="{{ url(content('portada.imagen')) }}">@endif
    <meta name="theme-color" content="#493226">
    @if ($editing)
        <meta name="robots" content="noindex, nofollow">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="inline-endpoint" content="{{ route('admin.inline.update', '__KEY__') }}">
    @endif
    @if ($favicon)<link rel="icon" href="{{ $favicon }}">@endif
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}?v={{ filemtime(public_path('css/site.css')) }}">
    @if ($editing)
        <link rel="stylesheet" href="{{ asset('css/inline-edit.css') }}?v={{ filemtime(public_path('css/inline-edit.css')) }}">
    @endif
    @stack('head')
</head>
<body>
<a href="#contenido" class="skip-link">Saltar al contenido</a>

@if ($editing)
    <div class="ie-toolbar" role="region" aria-label="Modo edición">
        <div class="ie-toolbar-info">
            <span class="ie-pulse"></span>
            <strong>Modo edición</strong>
            <span class="ie-hint">Haz clic en un texto para escribir o en una imagen para cambiarla. Se guarda automáticamente.</span>
        </div>
        <div class="ie-toolbar-actions">
            <span class="ie-status" id="ie-status"></span>
            <nav class="ie-pages" aria-label="Página a editar">
                <a href="{{ route('home', ['editar' => 1]) }}" @class(['ie-exit', 'active' => request()->routeIs('home')])>Inicio</a>
                <a href="{{ route('nosotros', ['editar' => 1]) }}" @class(['ie-exit', 'active' => request()->routeIs('nosotros')])>Nosotros</a>
                <a href="{{ route('prepago', ['editar' => 1]) }}" @class(['ie-exit', 'active' => request()->routeIs('prepago')])>Prepago</a>
                <a href="{{ route('medicos', ['editar' => 1]) }}" @class(['ie-exit', 'active' => request()->routeIs('medicos')])>Médicos</a>
                <a href="{{ route('blog.index', ['editar' => 1]) }}" @class(['ie-exit', 'active' => request()->routeIs('blog.*')])>Blog</a>
                <a href="{{ route('articulos.index', ['editar' => 1]) }}" @class(['ie-exit', 'active' => request()->routeIs('articulos.*')])>Artículos</a>
                <a href="{{ route('residencia', ['editar' => 1]) }}" @class(['ie-exit', 'active' => request()->routeIs('residencia')])>Residencia</a>
            </nav>
            <a href="{{ url()->current() }}" class="ie-btn ie-exit" target="_blank" rel="noopener"><x-admin.icon name="eye" :size="15" /> Ver como visitante</a>
            <a href="{{ route('admin.dashboard') }}" class="ie-btn ie-btn-primary ie-exit"><x-admin.icon name="arrow-left" :size="15" /> Volver al panel</a>
        </div>
    </div>
@endif

<div class="topbar">
    <div class="container topbar-inner">
        <div class="topbar-info">
            @if (content('contacto.horario'))
                <span><x-admin.icon name="clock" :size="14" /> <span {{ editable('contacto.horario') }}>{{ content('contacto.horario') }}</span></span>
            @endif
            @foreach ($phones as $phone)
                <a href="tel:{{ tel_href($phone) }}"><x-admin.icon name="phone" :size="14" /> {{ trim($phone) }}</a>
            @endforeach
            @if (content('contacto.email'))
                <a href="mailto:{{ content('contacto.email') }}" class="topbar-email"><x-admin.icon name="mail" :size="14" /> {{ content('contacto.email') }}</a>
            @endif
        </div>
        <div class="topbar-socials">
            @foreach ($socials as $network => $link)
                <a href="{{ $link }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($network) }}" {{ editable_link('general.'.$network) }}><x-admin.icon :name="$network" :size="15" /></a>
            @endforeach
        </div>
    </div>
</div>

<header class="site-header" id="site-header">
    <div class="container header-inner">
        <a href="{{ route('home') }}" class="brand" aria-label="{{ $siteName }}, inicio">
            @if ($logo)<span class="brand-logo"><img src="{{ $logo }}" alt="" width="54" height="54" {{ editable('general.logo') }}></span>@endif
            @if ($logoText)
                <span class="brand-text"><img src="{{ $logoText }}" alt="{{ $siteName }}" height="40" {{ editable('general.logo_texto') }}></span>
            @else
                <span class="brand-name" {{ editable('general.nombre_sitio') }}>{{ $siteName }}</span>
            @endif
        </a>

        <nav class="main-nav" id="main-nav" aria-label="Principal">
            <ul>
                @if (mostrar('menu.inicio'))<li><a href="{{ route('home') }}" @class(['active' => request()->routeIs('home')])>{{ texto('menu.inicio', 'Inicio') }}</a></li>@endif
                @if (mostrar('menu.nosotros'))<li><a href="{{ route('nosotros') }}" @class(['active' => request()->routeIs('nosotros')])>{{ texto('menu.nosotros', 'Nosotros') }}</a></li>@endif
                @if ($navAreas->isNotEmpty() && mostrar('menu.areas'))
                    <li class="has-dropdown">
                        <a href="{{ route('home') }}#areas" @class(['active' => $inAreas])>{{ texto('menu.areas', 'Áreas') }} <x-admin.icon name="chevron-down" :size="14" /></a>
                        <ul class="dropdown">
                            @foreach ($navAreas as $area)
                                <li>
                                    <a href="{{ $area->url() }}">{{ $area->title }}</a>
                                    @foreach ($area->children as $child)
                                        <a href="{{ $child->url() }}" class="dropdown-sub">{{ $child->title }}</a>
                                    @endforeach
                                </li>
                            @endforeach
                        </ul>
                    </li>
                @endif
                @if (mostrar('menu.servicios') && (mostrar('menu.prepago') || mostrar('menu.medicos')))
                    <li class="has-dropdown">
                        <a href="{{ route('prepago') }}" @class(['active' => $inServices])>{{ texto('menu.servicios', 'Servicios') }} <x-admin.icon name="chevron-down" :size="14" /></a>
                        <ul class="dropdown">
                            @if (mostrar('menu.prepago'))<li><a href="{{ route('prepago') }}">{{ texto('menu.prepago', 'Servicio jurídico prepago') }}</a></li>@endif
                            @if (mostrar('menu.medicos'))<li><a href="{{ route('medicos') }}">{{ texto('menu.medicos', 'Médicos y odontólogos') }}</a></li>@endif
                        </ul>
                    </li>
                @endif
                @if (mostrar('menu.blog'))<li><a href="{{ route('blog.index') }}" @class(['active' => request()->routeIs('blog.*')])>{{ texto('menu.blog', 'Blog') }}</a></li>@endif
                @if (mostrar('menu.articulos'))<li><a href="{{ route('articulos.index') }}" @class(['active' => request()->routeIs('articulos.*')])>{{ texto('menu.articulos', 'Artículos') }}</a></li>@endif
                @if (mostrar('menu.residencia'))<li><a href="{{ route('residencia') }}" @class(['active' => request()->routeIs('residencia')])>{{ texto('menu.residencia', 'Residencia Legal y Fiscal') }}</a></li>@endif
                @if (mostrar('menu.olivos'))<li><a href="{{ content('menu.olivos_enlace', 'https://ruvicha-desarrollo-inmobiliario.com/') }}" {{ editable_link('menu.olivos_enlace') }}>{{ texto('menu.olivos', 'Los Olivos') }}</a></li>@endif
                @if (mostrar('menu.clientes'))
                    @php $clientesUrl = content('menu.clientes_enlace', 'https://sistema.juricorpvillanueva.com/login'); @endphp
                    <li class="has-dropdown">
                        <a href="{{ $clientesUrl }}">{{ texto('menu.clientes', 'Área de clientes') }} <x-admin.icon name="chevron-down" :size="14" /></a>
                        <ul class="dropdown">
                            <li><a href="{{ $clientesUrl }}" {{ editable_link('menu.clientes_enlace') }}>{{ texto('menu.ingresar', 'Ingresar') }}</a></li>
                        </ul>
                    </li>
                @endif
                @if (mostrar('menu.contacto'))<li><a href="#contacto">{{ texto('menu.contacto', 'Contacto') }}</a></li>@endif
            </ul>
            @if (mostrar('menu.boton'))
                <a href="{{ content('menu.boton_enlace', '#contacto') }}" class="btn btn-primary nav-cta" {{ editable_link('menu.boton_enlace') }}>{{ texto('menu.boton', 'Consultar') }}</a>
            @endif
        </nav>

        <button class="nav-toggle" id="nav-toggle" aria-label="Abrir menú" aria-expanded="false" aria-controls="main-nav">
            <span></span><span></span><span></span>
        </button>
    </div>
</header>

<main id="contenido">
    @yield('content')
</main>

<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-brand">
            <a href="{{ route('home') }}" class="brand brand-footer">
                @if ($logo)<span class="brand-logo"><img src="{{ $logo }}" alt="" width="54" height="54" loading="lazy"></span>@endif
                <span class="brand-name">{{ $siteName }}<small>{{ content('general.nombre_largo') }}</small></span>
            </a>
            <p {{ editable('general.descripcion') }}>{{ content('general.descripcion') }}</p>
            <div class="socials">
                @foreach ($socials as $network => $link)
                    <a href="{{ $link }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($network) }}"><x-admin.icon :name="$network" /></a>
                @endforeach
                @if ($whatsapp)
                    <a href="https://wa.me/{{ $whatsapp }}" target="_blank" rel="noopener" aria-label="WhatsApp"><x-admin.icon name="message-circle" /></a>
                @endif
                @if (content('contacto.email'))
                    <a href="mailto:{{ content('contacto.email') }}" aria-label="Email"><x-admin.icon name="mail" /></a>
                @endif
            </div>
        </div>

        <div>
            <h3>{{ texto('pie.areas_titulo', 'Áreas de práctica') }}</h3>
            <ul class="footer-links">
                @foreach ($navAreas->take(8) as $area)
                    <li><a href="{{ $area->url() }}">{{ $area->title }}</a></li>
                @endforeach
            </ul>
        </div>

        <div>
            <h3>{{ texto('pie.contacto_titulo', 'Contacto') }}</h3>
            <ul class="footer-contact">
                @if (content('contacto.direccion'))
                    <li><x-admin.icon name="map-pin" :size="16" /> <span>{{ content('contacto.direccion') }}</span></li>
                @endif
                @foreach ($phones as $phone)
                    <li><x-admin.icon name="phone" :size="16" /> <a href="tel:{{ tel_href($phone) }}">{{ trim($phone) }}</a></li>
                @endforeach
                @if (content('contacto.email'))
                    <li><x-admin.icon name="mail" :size="16" /> <a href="mailto:{{ content('contacto.email') }}">{{ content('contacto.email') }}</a></li>
                @endif
            </ul>
        </div>

        <div id="suscripcion">
            <h3 {{ editable('pie.suscripcion_titulo') }}>{{ content('pie.suscripcion_titulo', 'Suscripción') }}</h3>
            <p class="footer-muted" {{ editable('pie.suscripcion_texto') }}>{{ content('pie.suscripcion_texto') }}</p>
            @if (session('subscribe_ok'))
                <p class="form-success"><x-admin.icon name="check-circle" :size="16" /> {{ texto('pie.suscripcion_ok', '¡Gracias por suscribirse!') }}</p>
            @else
                <form method="POST" action="{{ route('subscribe.store') }}" class="subscribe-form">
                    @csrf
                    <div class="hp" aria-hidden="true"><label>No completar <input type="text" name="zx_confirmacion" value="" tabindex="-1" autocomplete="one-time-code" data-lpignore="true" data-1p-ignore data-form-type="other"></label></div>
                    <label for="sub-email" class="sr-only">Email</label>
                    <input type="email" id="sub-email" name="email" placeholder="{{ content('pie.suscripcion_campo', 'Su email') ?: 'Su email' }}" required value="{{ $errors->subscribe->any() ? old('email') : '' }}">
                    <button type="submit" aria-label="Suscribirme"><x-admin.icon name="send" :size="18" /></button>
                </form>
                @error('email', 'subscribe')<p class="form-error">{{ $message }}</p>@enderror
            @endif
            <ul class="footer-links footer-links-small">
                @foreach (content_links('pie.enlaces', "Servicio jurídico prepago | /servicios-juridicos\nMédicos y odontólogos | /medicos-y-odontologos\nBlog | /blog") as $enlace)
                    <li><a href="{{ $enlace['url'] }}" @if ($enlace['externo']) target="_blank" rel="noopener" @endif>{{ $enlace['texto'] }}</a></li>
                @endforeach
            </ul>
            @if (edit_mode())<button type="button" class="ie-btn" {{ editable('pie.enlaces', modal: true) }}>Editar enlaces</button>@endif
        </div>
    </div>

    <div class="container footer-bottom">
        <p>© {{ date('Y') }} <span {{ editable('general.copyright') }}>{{ content('general.copyright') }}</span></p>
        <a href="{{ route('admin.login') }}" class="footer-login" rel="nofollow">Acceso</a>
    </div>
</footer>

@if ($whatsapp)
    <a href="https://wa.me/{{ $whatsapp }}" class="wa-float" target="_blank" rel="noopener" aria-label="Escríbanos por WhatsApp">
        @if (content('general.whatsapp_mensaje'))<span class="wa-bubble" {{ editable('general.whatsapp_mensaje') }}>{{ content('general.whatsapp_mensaje') }}</span>@endif
        <span class="wa-icon"><x-admin.icon name="message-circle" :size="28" /></span>
    </a>
@endif

<script src="{{ asset('js/site.js') }}?v={{ filemtime(public_path('js/site.js')) }}" defer></script>
@if ($editing)
    <script src="{{ asset('js/inline-edit.js') }}?v={{ filemtime(public_path('js/inline-edit.js')) }}" defer></script>
@endif
@stack('scripts')
</body>
</html>
