@extends('admin.layouts.app')

@php $editing = $area->exists; @endphp

@section('title', $editing ? 'Editar área' : 'Nueva área')

@section('breadcrumb')
    <a href="{{ route('admin.areas.index') }}">Áreas de práctica</a>
    <x-admin.icon name="chevron-right" :size="14" />
    <span class="current">{{ $editing ? $area->title : 'Nueva área' }}</span>
@endsection

@section('content')
    <div class="page-header">
        <div>
            <h1>{{ $editing ? 'Editar área' : 'Nueva área' }}</h1>
            <p>Lo que escribas acá es lo que se ve en la página del área.</p>
        </div>
        @if ($editing)
            <div class="actions">
                <a href="{{ $area->url() }}" target="_blank" rel="noopener" class="btn"><x-admin.icon name="eye" :size="16" /> {{ $area->active ? 'Ver en el sitio' : 'Vista previa' }}</a>
            </div>
        @endif
    </div>

    <form method="POST" action="{{ $editing ? route('admin.areas.update', $area) : route('admin.areas.store') }}" enctype="multipart/form-data" class="post-editor" data-track-changes>
        @csrf
        @if ($editing) @method('PUT') @endif

        <div class="post-editor-main">
            <div class="card">
                <div class="form-section">
                    <div class="field">
                        <label for="title">Título</label>
                        <input type="text" id="title" name="title" value="{{ old('title', $area->title) }}" required maxlength="200" class="input-lg @error('title') is-invalid @enderror" placeholder="Ej: Derecho de Familia">
                    </div>
                    <div class="field">
                        <label for="excerpt">Resumen <span class="optional">(se muestra en la tarjeta de la portada)</span></label>
                        <textarea id="excerpt" name="excerpt" rows="2" maxlength="300" style="min-height:70px">{{ old('excerpt', $area->excerpt) }}</textarea>
                    </div>
                    <div class="field">
                        <label for="body">Contenido</label>
                        <div class="md-toolbar" data-target="body">
                            <button type="button" data-md="heading" title="Subtítulo"><b>T</b></button>
                            <button type="button" data-md="bold" title="Negrita"><b>N</b></button>
                            <button type="button" data-md="italic" title="Cursiva"><i>C</i></button>
                            <button type="button" data-md="list" title="Lista">• Lista</button>
                            <button type="button" data-md="link" title="Enlace"><x-admin.icon name="link" :size="14" /> Enlace</button>
                            <button type="button" data-md="quote" title="Cita">“ Cita</button>
                        </div>
                        <textarea id="body" name="body" rows="20" class="md-editor">{{ old('body', $area->body) }}</textarea>
                        <div class="help">Usa los botones para dar formato. Deja una línea en blanco para separar párrafos.</div>
                    </div>
                </div>
            </div>
        </div>

        <aside class="post-editor-side">
            <div class="card">
                <div class="card-head"><h2>Publicación</h2></div>
                <div class="card-body">
                    <div class="field">
                        <label class="switch">
                            <input type="checkbox" name="active" value="1" @checked(old('active', $area->active))>
                            <span class="track"></span> Publicada
                        </label>
                    </div>
                    <div class="field">
                        <label class="switch">
                            <input type="checkbox" name="featured" value="1" @checked(old('featured', $area->featured))>
                            <span class="track"></span> Mostrar en la portada
                        </label>
                    </div>
                    <div class="field">
                        <label for="parent_id">Dentro de</label>
                        <select id="parent_id" name="parent_id" @class(['is-invalid' => $errors->has('parent_id')])>
                            <option value="">— Es un área principal —</option>
                            @foreach ($parents as $parent)
                                <option value="{{ $parent->id }}" @selected((string) old('parent_id', $area->parent_id) === (string) $parent->id)>{{ $parent->title }}</option>
                            @endforeach
                        </select>
                        <div class="help">Ej.: «Sociedades» va dentro de «Derecho Comercial» y aparece en su menú.</div>
                    </div>
                    <div class="field">
                        <label for="grupo">Grupo</label>
                        <input type="text" id="grupo" name="grupo" value="{{ old('grupo', $area->grupo) }}" maxlength="80" list="grupos" @class(['is-invalid' => $errors->has('grupo')])>
                        <datalist id="grupos">
                            @foreach (\App\Models\Area::query()->whereNotNull('grupo')->ordered()->pluck('grupo')->unique() as $grupo)
                                <option value="{{ $grupo }}">
                            @endforeach
                        </datalist>
                        <div class="help">Título bajo el que se agrupa en la portada y en el menú (ej.: «Prevención»). Solo para áreas principales.</div>
                    </div>
                    <div class="field">
                        <label for="sort">Orden</label>
                        <input type="number" id="sort" name="sort" value="{{ old('sort', $area->sort) }}" min="0" max="9999">
                        <div class="help">Menor número, aparece primero.</div>
                    </div>
                </div>
                <div class="card-foot">
                    @if ($editing)
                        <button type="submit" form="delete-area" class="btn btn-danger-soft" style="margin-right:auto"><x-admin.icon name="trash" :size="15" /></button>
                    @endif
                    <button type="submit" class="btn btn-primary"><x-admin.icon name="save" :size="16" /> {{ $editing ? 'Guardar' : 'Crear área' }}</button>
                </div>
            </div>

            <div class="card">
                <div class="card-head"><h2>Imagen</h2></div>
                <div class="card-body">
                    <label class="dropzone dropzone-cover">
                        <span class="thumb">
                            @if ($area->imageUrl())
                                <img src="{{ $area->imageUrl() }}" alt="">
                            @else
                                <x-admin.icon name="image" :size="26" />
                            @endif
                        </span>
                        <span class="text">
                            <strong><x-admin.icon name="upload" :size="15" /> {{ $area->image ? 'Cambiar imagen' : 'Subir imagen' }}</strong>
                            <span>JPG, PNG o WebP · máx. 5 MB</span><br>
                            <span class="filename"></span>
                        </span>
                        <input type="file" name="image" accept="image/jpeg,image/png,image/webp">
                    </label>
                    @if ($area->image)
                        <label class="checkbox" style="margin-top:10px;font-size:13px;color:var(--danger)"><input type="checkbox" name="remove_image" value="1"> Quitar imagen</label>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-head"><h2>Dirección web</h2></div>
                <div class="card-body">
                    <div class="field">
                        <label for="slug" class="sr-only">Dirección</label>
                        <div class="slug-field">
                            <span>/</span>
                            <input type="text" id="slug" name="slug" value="{{ old('slug', $area->slug) }}" placeholder="se-genera-sola" maxlength="200">
                        </div>
                        <div class="help">Déjalo vacío y se genera a partir del título.</div>
                    </div>
                </div>
            </div>
        </aside>
    </form>

    @if ($editing)
        <form id="delete-area" method="POST" action="{{ route('admin.areas.destroy', $area) }}" data-confirm="¿Eliminar esta área? No se puede deshacer.">
            @csrf
            @method('DELETE')
        </form>
    @endif
@endsection
