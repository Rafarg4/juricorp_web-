@extends('admin.layouts.app')

@section('title', 'Mi perfil')

@php($initials = collect(explode(' ', $user->name))->filter()->take(2)->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode(''))

@section('content')
    <div class="page-header">
        <div style="display:flex;align-items:center;gap:16px">
            <div @class(['avatar', 'lg', 'dev' => $user->isDeveloper()])>{{ $initials }}</div>
            <div>
                <h1>{{ $user->name }}</h1>
                <p style="margin-top:4px;display:flex;align-items:center;gap:8px;flex-wrap:wrap">
                    {{ $user->email }}
                    <span @class(['badge', 'badge-dev' => $user->isDeveloper()])>
                        <x-admin.icon :name="$user->isDeveloper() ? 'code' : 'shield'" /> {{ $user->role->label() }}
                    </span>
                </p>
            </div>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.profile.update') }}" class="card">
        @csrf
        @method('PUT')

        <div class="form-section">
            <h3 class="form-section-title"><span class="icon-chip sm"><x-admin.icon name="user" :size="16" /></span> Datos personales</h3>
            <div class="form-row">
                <div class="field">
                    <label for="name">Nombre</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required @class(['is-invalid' => $errors->has('name')])>
                </div>
                <div class="field">
                    <label for="email">Email</label>
                    <div class="input-icon">
                        <x-admin.icon name="mail" :size="16" />
                        <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required @class(['is-invalid' => $errors->has('email')])>
                    </div>
                </div>
            </div>
        </div>

        <div class="form-section">
            <h3 class="form-section-title"><span class="icon-chip sm rose"><x-admin.icon name="lock" :size="16" /></span> Cambiar contraseña</h3>
            <div class="field">
                <label for="current_password">Contraseña actual</label>
                <input type="password" id="current_password" name="current_password" autocomplete="current-password" style="max-width:calc(50% - 10px);min-width:240px" @class(['is-invalid' => $errors->has('current_password')])>
            </div>
            <div class="form-row">
                <div class="field">
                    <label for="password">Nueva contraseña</label>
                    <input type="password" id="password" name="password" autocomplete="new-password" @class(['is-invalid' => $errors->has('password')])>
                    <div class="help">Mínimo 8 caracteres. Déjala vacía si no quieres cambiarla.</div>
                </div>
                <div class="field">
                    <label for="password_confirmation">Repetir nueva contraseña</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password">
                </div>
            </div>
        </div>

        <div class="card-foot">
            <button type="submit" class="btn btn-primary"><x-admin.icon name="save" :size="16" /> Guardar cambios</button>
        </div>
    </form>
@endsection
