<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Ingresar · {{ content('general.nombre_sitio', config('app.name')) }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ filemtime(public_path('css/admin.css')) }}">
</head>
<body>
@php
    $siteName = content('general.nombre_sitio', config('app.name'));
    $logo = content('general.logo');
@endphp
<div class="auth">
    <aside class="auth-aside">
        <div class="brand">
            <div class="brand-logo">@if ($logo)<img src="{{ $logo }}" alt="">@else{{ mb_strtoupper(mb_substr($siteName, 0, 1)) }}@endif</div>
            {{ $siteName }}
        </div>

        <div>
            <h2>Administra tu sitio sin tocar código.</h2>
            <p>Cambia textos, imágenes y datos de contacto en segundos, desde un solo lugar.</p>
            <div class="auth-features">
                <div><span class="icon-chip"><x-admin.icon name="type" /></span> Edita todos los textos de tu página</div>
                <div><span class="icon-chip"><x-admin.icon name="image" /></span> Sube y reemplaza imágenes al instante</div>
                <div><span class="icon-chip"><x-admin.icon name="shield" /></span> Acceso seguro por roles</div>
            </div>
        </div>

        <div class="foot">© {{ date('Y') }} {{ $siteName }}</div>
    </aside>

    <main class="auth-main">
        <div class="auth-form">
            <div class="auth-mobile-brand">
                <div class="brand-logo">@if ($logo)<img src="{{ $logo }}" alt="">@else{{ mb_strtoupper(mb_substr($siteName, 0, 1)) }}@endif</div>
                {{ $siteName }}
            </div>

            <h1>Bienvenido de nuevo</h1>
            <p class="lead">Ingresa tus credenciales para acceder al panel.</p>

            @if ($errors->any())
                <div class="alert alert-error">
                    <x-admin.icon name="alert-circle" />
                    <div>{{ $errors->first() }}</div>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.attempt') }}">
                @csrf
                <div class="field">
                    <label for="email">Email</label>
                    <div class="input-icon">
                        <x-admin.icon name="mail" />
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="tu@email.com">
                    </div>
                </div>
                <div class="field">
                    <label for="password">Contraseña</label>
                    <div class="input-icon">
                        <x-admin.icon name="lock" />
                        <input type="password" id="password" name="password" required autocomplete="current-password" placeholder="••••••••">
                    </div>
                </div>
                <div class="row-between">
                    <label class="checkbox"><input type="checkbox" name="remember" value="1"> Mantener sesión iniciada</label>
                </div>
                <button type="submit" class="btn btn-primary btn-block">
                    Ingresar <x-admin.icon name="chevron-right" :size="16" />
                </button>
            </form>
        </div>
    </main>
</div>
</body>
</html>
