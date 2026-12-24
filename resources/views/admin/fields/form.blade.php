@extends('admin.layouts.app')

@php($editing = $field->exists)

@section('title', $editing ? 'Editar campo' : 'Nuevo campo')

@section('breadcrumb')
    <a href="{{ route('admin.fields.index') }}">Campos</a>
    <x-admin.icon name="chevron-right" :size="14" />
    <span class="current">{{ $editing ? $field->label : 'Nuevo campo' }}</span>
@endsection

@section('content')
    <div class="page-header">
        <div>
            <h1>{{ $editing ? 'Editar campo' : 'Nuevo campo' }}</h1>
            <p>Los campos aparecen en la sección correspondiente del editor de contenido.</p>
        </div>
    </div>

    <form method="POST" action="{{ $editing ? route('admin.fields.update', $field) : route('admin.fields.store') }}" class="card">
        @csrf
        @if ($editing) @method('PUT') @endif

        <div class="form-section">
            <h3 class="form-section-title"><span class="icon-chip sm"><x-admin.icon name="code" :size="16" /></span> Identificación</h3>
            <div class="form-row">
                <div class="field">
                    <label for="section">Sección</label>
                    <div class="input-icon">
                        <x-admin.icon name="folder" :size="16" />
                        <input type="text" id="section" name="section" list="sections" value="{{ old('section', $field->section) }}" required placeholder="inicio" @class(['is-invalid' => $errors->has('section')])>
                    </div>
                    <datalist id="sections">
                        @foreach ($sections as $s)<option value="{{ $s }}">@endforeach
                    </datalist>
                    <div class="help">Agrupa campos en el panel. Ej: inicio, nosotros, contacto.</div>
                </div>
                <div class="field">
                    <label for="key">Clave</label>
                    <div class="input-icon">
                        <x-admin.icon name="code" :size="16" />
                        <input type="text" id="key" name="key" value="{{ old('key', $field->key) }}" required placeholder="inicio.titulo" @class(['is-invalid' => $errors->has('key')])>
                    </div>
                    <div class="help">Se usa en Blade: <code>content('inicio.titulo')</code>. No la cambies si ya está en uso.</div>
                </div>
            </div>
        </div>

        <div class="form-section">
            <h3 class="form-section-title"><span class="icon-chip sm green"><x-admin.icon name="pencil" :size="16" /></span> Presentación</h3>
            <div class="form-row">
                <div class="field">
                    <label for="label">Etiqueta visible</label>
                    <input type="text" id="label" name="label" value="{{ old('label', $field->label) }}" required placeholder="Título principal" @class(['is-invalid' => $errors->has('label')])>
                </div>
                <div class="field">
                    <label for="type">Tipo de campo</label>
                    <select id="type" name="type" required>
                        @foreach (\App\Enums\ContentType::cases() as $type)
                            <option value="{{ $type->value }}" @selected(old('type', $field->type?->value) === $type->value)>{{ $type->label() }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="field">
                    <label for="help">Texto de ayuda <span class="optional">(opcional)</span></label>
                    <input type="text" id="help" name="help" value="{{ old('help', $field->help) }}" placeholder="Recomendado: 1920×1080 px">
                </div>
                <div class="field">
                    <label for="sort">Orden</label>
                    <input type="number" id="sort" name="sort" min="0" value="{{ old('sort', $field->sort) }}">
                    <div class="help">Los números menores aparecen primero.</div>
                </div>
            </div>
        </div>

        <div class="card-foot">
            <a href="{{ route('admin.fields.index') }}" class="btn">Cancelar</a>
            <button type="submit" class="btn btn-primary"><x-admin.icon name="save" :size="16" /> {{ $editing ? 'Guardar' : 'Crear campo' }}</button>
        </div>
    </form>
@endsection
