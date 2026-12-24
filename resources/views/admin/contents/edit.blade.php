@extends('admin.layouts.app')

@use('App\Enums\ContentType')
@php
    $isDev = auth()->user()->isDeveloper();
    $sectionName = section_label($section);
@endphp

@section('title', $sectionName)

@section('breadcrumb')
    <a href="{{ route('admin.contents.index') }}">Contenido</a>
    <x-admin.icon name="chevron-right" :size="14" />
    <span class="current">{{ $sectionName }}</span>
@endsection

@section('content')
    <div class="page-header">
        <div style="display:flex;align-items:center;gap:14px">
            <span class="icon-chip"><x-admin.icon :name="\App\Support\Icon::forSection($section)" :size="20" /></span>
            <div>
                <h1>{{ $sectionName }}</h1>
                <p style="margin-top:2px">Modifica los campos y pulsa «Guardar cambios».</p>
            </div>
        </div>
        @if ($isDev)
            <div class="actions">
                <a href="{{ route('admin.fields.create', ['section' => $section]) }}" class="btn"><x-admin.icon name="plus" :size="16" /> Agregar campo</a>
            </div>
        @endif
    </div>

    <form method="POST" action="{{ route('admin.contents.update', $section) }}" enctype="multipart/form-data" data-track-changes>
        @csrf
        @method('PUT')

        <div class="card">
            @foreach ($fields as $field)
                @php
                    $name = "fields[{$field->id}]";
                    $dotName = "fields.{$field->id}";
                    $id = "f{$field->id}";
                    $invalid = $errors->has($dotName) ? 'is-invalid' : '';
                @endphp
                <div class="content-field">
                    <div class="meta">
                        <label class="name" for="{{ $id }}"><x-admin.icon :name="$field->type->icon()" :size="16" /> {{ $field->label }}</label>
                        @if ($field->help)<div class="help">{{ $field->help }}</div>@endif
                        @if ($isDev)<code>{{ $field->key }}</code>@endif
                    </div>

                    <div>
                        @switch($field->type)
                            @case(ContentType::Textarea)
                                <textarea id="{{ $id }}" name="{{ $name }}" class="{{ $invalid }}" rows="4">{{ old($dotName, $field->value) }}</textarea>
                                @break

                            @case(ContentType::Image)
                                <label class="dropzone">
                                    <span class="thumb">
                                        @if ($field->value)
                                            <img src="{{ \App\Models\Content::imageUrl($field->value) }}" alt="{{ $field->label }}">
                                        @else
                                            <x-admin.icon name="image" :size="26" />
                                        @endif
                                    </span>
                                    <span class="text">
                                        <strong><x-admin.icon name="upload" :size="15" /> {{ $field->value ? 'Reemplazar imagen' : 'Subir imagen' }}</strong>
                                        <span>Haz clic o arrastra un archivo · JPG, PNG, WebP o GIF · máx. 5 MB</span><br>
                                        <span class="filename"></span>
                                    </span>
                                    <input type="file" id="{{ $id }}" name="{{ $name }}" accept="image/jpeg,image/png,image/webp,image/gif">
                                </label>
                                @if ($field->value)
                                    <div class="image-actions">
                                        <a href="{{ \App\Models\Content::imageUrl($field->value) }}" target="_blank" rel="noopener"><x-admin.icon name="eye" :size="14" /> Ver actual</a>
                                        <label class="checkbox" style="font-size:13px;color:var(--danger)">
                                            <input type="checkbox" name="remove[{{ $field->id }}]" value="1"> Quitar imagen
                                        </label>
                                    </div>
                                @endif
                                @break

                            @case(ContentType::Video)
                                <label class="dropzone">
                                    <span class="thumb">
                                        @if ($field->value)
                                            <video src="{{ \App\Models\Content::imageUrl($field->value) }}" muted preload="metadata" style="width:100%;height:100%;object-fit:cover"></video>
                                        @else
                                            <x-admin.icon name="video" :size="26" />
                                        @endif
                                    </span>
                                    <span class="text">
                                        <strong><x-admin.icon name="upload" :size="15" /> {{ $field->value ? 'Reemplazar video' : 'Subir video' }}</strong>
                                        <span>MP4 o WebM · máx. 100 MB (según el límite del servidor)</span><br>
                                        <span class="filename"></span>
                                    </span>
                                    <input type="file" id="{{ $id }}" name="{{ $name }}" accept="video/mp4,video/webm">
                                </label>
                                @if ($field->value)
                                    <div class="image-actions">
                                        <a href="{{ \App\Models\Content::imageUrl($field->value) }}" target="_blank" rel="noopener"><x-admin.icon name="eye" :size="14" /> Ver actual</a>
                                        <label class="checkbox" style="font-size:13px;color:var(--danger)">
                                            <input type="checkbox" name="remove[{{ $field->id }}]" value="1"> Quitar video
                                        </label>
                                    </div>
                                @endif
                                @break

                            @case(ContentType::Gallery)
                                @php($images = $field->galleryPaths())
                                @if ($images)
                                    <div class="gallery-admin">
                                        @foreach ($images as $path)
                                            <label class="gallery-admin-item">
                                                <img src="{{ \App\Models\Content::imageUrl($path) }}" alt="" loading="lazy">
                                                <span class="gallery-admin-remove">
                                                    <input type="checkbox" name="remove_gallery[{{ $field->id }}][]" value="{{ $path }}">
                                                    <x-admin.icon name="trash" :size="13" /> Quitar
                                                </span>
                                            </label>
                                        @endforeach
                                    </div>
                                    <div class="help" style="margin:-4px 0 12px">{{ count($images) }} fotos. Marca «Quitar» en las que quieras eliminar y guarda.</div>
                                @endif
                                <label class="dropzone">
                                    <span class="thumb"><x-admin.icon name="layers" :size="26" /></span>
                                    <span class="text">
                                        <strong><x-admin.icon name="upload" :size="15" /> Agregar fotos</strong>
                                        <span>Puedes elegir varias a la vez · JPG, PNG o WebP · máx. 5 MB cada una</span><br>
                                        <span class="filename"></span>
                                    </span>
                                    <input type="file" id="{{ $id }}" name="fields[{{ $field->id }}][]" accept="{{ $field->type->accept() }}" multiple>
                                </label>
                                @foreach ($errors->get($dotName.'.*') as $messages)
                                    <div class="error"><x-admin.icon name="alert-circle" :size="14" /> {{ $messages[0] }}</div>
                                @endforeach
                                @break

                            @case(ContentType::File)
                                <label class="dropzone">
                                    <span class="thumb"><x-admin.icon name="file-text" :size="26" /></span>
                                    <span class="text">
                                        <strong><x-admin.icon name="upload" :size="15" /> {{ $field->value ? 'Reemplazar PDF' : 'Subir PDF' }}</strong>
                                        <span>Solo PDF · máx. 20 MB</span><br>
                                        <span class="filename"></span>
                                    </span>
                                    <input type="file" id="{{ $id }}" name="{{ $name }}" accept="application/pdf">
                                </label>
                                @if ($field->value)
                                    <div class="image-actions">
                                        <a href="{{ \App\Models\Content::imageUrl($field->value) }}" target="_blank" rel="noopener"><x-admin.icon name="eye" :size="14" /> Ver PDF actual</a>
                                        <label class="checkbox" style="font-size:13px;color:var(--danger)">
                                            <input type="checkbox" name="remove[{{ $field->id }}]" value="1"> Quitar archivo
                                        </label>
                                    </div>
                                @endif
                                @break

                            @case(ContentType::Email)
                                <div class="input-icon">
                                    <x-admin.icon name="mail" :size="16" />
                                    <input type="email" id="{{ $id }}" name="{{ $name }}" class="{{ $invalid }}" value="{{ old($dotName, $field->value) }}" placeholder="nombre@dominio.com">
                                </div>
                                @break

                            @case(ContentType::Color)
                                @php($color = old($dotName, $field->value ?: '#000000'))
                                <div class="color-field">
                                    <input type="color" value="{{ $color }}" aria-label="{{ $field->label }}">
                                    <input type="text" id="{{ $id }}" name="{{ $name }}" class="{{ $invalid }}" value="{{ $color }}" maxlength="7">
                                </div>
                                @break

                            @case(ContentType::Url)
                                <div class="input-icon">
                                    <x-admin.icon name="link" :size="16" />
                                    <input type="text" id="{{ $id }}" name="{{ $name }}" class="{{ $invalid }}" value="{{ old($dotName, $field->value) }}" placeholder="https://...">
                                </div>
                                @break

                            @default
                                <input type="text" id="{{ $id }}" name="{{ $name }}" class="{{ $invalid }}" value="{{ old($dotName, $field->value) }}">
                        @endswitch

                        @error($dotName)
                            <div class="error"><x-admin.icon name="alert-circle" :size="14" /> {{ $message }}</div>
                        @enderror
                    </div>
                </div>
            @endforeach
        </div>

        <div class="sticky-save">
            <span class="hint"><x-admin.icon name="check-circle" :size="16" /> Todo guardado</span>
            <div class="buttons">
                <a href="{{ route('admin.contents.index') }}" class="btn"><x-admin.icon name="arrow-left" :size="16" /> <span class="hide-sm">Volver</span></a>
                <button type="submit" class="btn btn-primary"><x-admin.icon name="save" :size="16" /> Guardar cambios</button>
            </div>
        </div>
    </form>
@endsection
