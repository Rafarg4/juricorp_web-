@extends('admin.layouts.app')

@php
    $editing = $user->exists;
    $isSelf = $editing && $user->is(auth()->user());
@endphp

@section('title', $editing ? 'Editar usuario' : 'Nuevo usuario')

@section('breadcrumb')
    <a href="{{ route('admin.users.index') }}">Usuarios</a>
    <x-admin.icon name="chevron-right" :size="14" />
    <span class="current">{{ $editing ? $user->name : 'Nuevo usuario' }}</span>
@endsection

@section('content')
    <div class="page-header">
        <div>
            <h1>{{ $editing ? 'Editar usuario' : 'Nuevo usuario' }}</h1>
            <p>{{ $editing ? 'Actualiza los datos y permisos de este usuario.' : 'Da acceso al panel a una nueva persona.' }}</p>
        </div>
    </div>

    <form method="POST" action="{{ $editing ? route('admin.users.update', $user) : route('admin.users.store') }}" class="card">
        @csrf
        @if ($editing) @method('PUT') @endif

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
                        <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required autocomplete="off" @class(['is-invalid' => $errors->has('email')])>
                    </div>
                </div>
            </div>
        </div>

        <div class="form-section">
            <h3 class="form-section-title"><span class="icon-chip sm amber"><x-admin.icon name="shield" :size="16" /></span> Permisos</h3>
            <div class="form-row">
                <div class="field">
                    <label for="role">Rol</label>
                    <select id="role" name="role" required @disabled($isSelf)>
                        @foreach (\App\Enums\Role::cases() as $role)
                            <option value="{{ $role->value }}" @selected(old('role', $user->role?->value) === $role->value)>{{ $role->label() }}</option>
                        @endforeach
                    </select>
                    @if ($isSelf)
                        <input type="hidden" name="role" value="{{ $user->role->value }}">
                        <div class="help">No puedes cambiar tu propio rol.</div>
                    @else
                        <div class="help"><b>Administrador:</b> edita textos e imágenes. <b>Desarrollador:</b> además gestiona campos y usuarios.</div>
                    @endif
                </div>
                <div class="field">
                    <span class="label">Acceso</span>
                    <label class="switch" style="margin-top:8px">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $user->is_active)) @disabled($isSelf)>
                        <span class="track"></span>
                        Usuario activo
                    </label>
                    @if ($isSelf)<input type="hidden" name="is_active" value="1">@endif
                    <div class="help">Los usuarios inactivos no pueden ingresar al panel.</div>
                </div>
            </div>
        </div>

        <div class="form-section">
            <h3 class="form-section-title"><span class="icon-chip sm rose"><x-admin.icon name="lock" :size="16" /></span> Contraseña</h3>
            <div class="form-row">
                <div class="field">
                    <label for="password">Contraseña @if($editing)<span class="optional">(dejar vacía para no cambiarla)</span>@endif</label>
                    <input type="password" id="password" name="password" @required(! $editing) autocomplete="new-password" @class(['is-invalid' => $errors->has('password')])>
                    <div class="help">Mínimo 8 caracteres.</div>
                </div>
                <div class="field">
                    <label for="password_confirmation">Repetir contraseña</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" @required(! $editing) autocomplete="new-password">
                </div>
            </div>
        </div>

        <div class="card-foot">
            <a href="{{ route('admin.users.index') }}" class="btn">Cancelar</a>
            <button type="submit" class="btn btn-primary"><x-admin.icon name="save" :size="16" /> {{ $editing ? 'Guardar cambios' : 'Crear usuario' }}</button>
        </div>
    </form>
@endsection
