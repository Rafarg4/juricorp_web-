<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Panel') · {{ content('general.nombre_sitio', config('app.name')) }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ filemtime(public_path('css/admin.css')) }}">
</head>
<body>
@php
    $user = auth()->user();
    $siteName = content('general.nombre_sitio', config('app.name'));
    $logo = content('general.logo');
    $initials = collect(explode(' ', $user->name))->filter()->take(2)->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('');
@endphp
<div class="layout">
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-head">
            <div class="brand-logo">
                @if ($logo)<img src="{{ $logo }}" alt="">@else{{ mb_strtoupper(mb_substr($siteName, 0, 1)) }}@endif
            </div>
            <div>
                <div class="brand-name">{{ $siteName }}</div>
                <div class="brand-sub">Panel de administración</div>
            </div>
        </div>

        <nav class="sidebar-nav">
            <a href="{{ route('admin.dashboard') }}" @class(['nav-link', 'active' => request()->routeIs('admin.dashboard')])>
                <x-admin.icon name="dashboard" /> Inicio
            </a>

            <div class="nav-title">Contenido</div>
            <a href="{{ route('admin.contents.index') }}" @class(['nav-link', 'active' => request()->routeIs('admin.contents.index')])>
                <x-admin.icon name="layers" /> Todas las secciones
            </a>
            @foreach ($navSections as $nav)
                <a href="{{ route('admin.contents.edit', $nav->section) }}"
                   @class(['nav-link', 'sub', 'active' => request()->route('section') === $nav->section])>
                    <x-admin.icon :name="\App\Support\Icon::forSection($nav->section)" :size="16" />
                    {{ section_label($nav->section) }}
                    <span class="count">{{ $nav->total }}</span>
                </a>
            @endforeach

            <a href="{{ route('admin.areas.index') }}" @class(['nav-link', 'active' => request()->routeIs('admin.areas.*')])>
                <x-admin.icon name="layers" /> Áreas de práctica
            </a>
            <a href="{{ route('admin.posts.index') }}" @class(['nav-link', 'active' => request()->routeIs('admin.posts.*')])>
                <x-admin.icon name="file-text" /> Blog
            </a>

            <div class="nav-title">Bandeja</div>
            <a href="{{ route('admin.messages.index') }}" @class(['nav-link', 'active' => request()->routeIs('admin.messages.*')])>
                <x-admin.icon name="inbox" /> Mensajes
                @if ($unreadMessages)<span class="count count-alert">{{ $unreadMessages }}</span>@endif
            </a>
            <a href="{{ route('admin.subscribers.index') }}" @class(['nav-link', 'active' => request()->routeIs('admin.subscribers.*')])>
                <x-admin.icon name="mail" /> Suscriptores
            </a>

            @if ($user->isDeveloper())
                <div class="nav-title">Desarrollador</div>
                <a href="{{ route('admin.fields.index') }}" @class(['nav-link', 'active' => request()->routeIs('admin.fields.*')])>
                    <x-admin.icon name="sliders" /> Campos editables
                </a>
                <a href="{{ route('admin.users.index') }}" @class(['nav-link', 'active' => request()->routeIs('admin.users.*')])>
                    <x-admin.icon name="users" /> Usuarios
                </a>
            @endif

            <div class="nav-title">Cuenta</div>
            <a href="{{ route('admin.profile.edit') }}" @class(['nav-link', 'active' => request()->routeIs('admin.profile.*')])>
                <x-admin.icon name="user" /> Mi perfil
            </a>
        </nav>

        <div class="sidebar-foot">
            <div class="user-card">
                <div @class(['avatar', 'dev' => $user->isDeveloper()])>{{ $initials }}</div>
                <div class="info">
                    <div class="name">{{ $user->name }}</div>
                    <div class="email">{{ $user->role->label() }}</div>
                </div>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="btn-icon" title="Cerrar sesión" aria-label="Cerrar sesión">
                        <x-admin.icon name="log-out" />
                    </button>
                </form>
            </div>
        </div>
    </aside>
    <div class="backdrop" id="backdrop"></div>

    <div class="main">
        <header class="topbar">
            <button type="button" class="btn-icon menu-toggle" id="menu-toggle" aria-label="Abrir menú">
                <x-admin.icon name="menu" />
            </button>
            <nav class="breadcrumb">
                <a href="{{ route('admin.dashboard') }}" class="hide-sm">Panel</a>
                <x-admin.icon name="chevron-right" :size="14" class="hide-sm" />
                @hasSection('breadcrumb')
                    @yield('breadcrumb')
                @else
                    <span class="current">@yield('title', 'Inicio')</span>
                @endif
            </nav>
            <div class="topbar-actions">
                <a href="{{ url('/') }}" target="_blank" rel="noopener" class="btn btn-sm btn-ghost">
                    <x-admin.icon name="globe" :size="16" /> <span class="hide-sm">Ver sitio</span>
                </a>
                <a href="{{ route('admin.inline.start') }}" class="btn btn-sm btn-primary">
                    <x-admin.icon name="pencil" :size="15" /> <span class="hide-sm">Editar página</span>
                </a>
                <span @class(['badge', 'badge-dev' => $user->isDeveloper()])>
                    <x-admin.icon :name="$user->isDeveloper() ? 'code' : 'shield'" /> {{ $user->role->label() }}
                </span>
            </div>
        </header>

        <main class="content">
            @if (session('status'))
                <div class="alert alert-success" data-dismissible>
                    <x-admin.icon name="check-circle" />
                    <div>{{ session('status') }}</div>
                    <button type="button" class="close" aria-label="Cerrar"><x-admin.icon name="x" :size="16" /></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error">
                    <x-admin.icon name="alert-circle" />
                    <div>
                        @if ($errors->count() === 1)
                            {{ $errors->first() }}
                        @else
                            <strong>Revisa los siguientes campos:</strong>
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
<script src="{{ asset('js/admin.js') }}?v={{ filemtime(public_path('js/admin.js')) }}" defer></script>
</body>
</html>
