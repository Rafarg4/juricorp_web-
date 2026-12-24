@extends('admin.layouts.app')

@php
    $editing = $post->exists;
    $status = old('status', $editing && ! $post->published_at ? 'draft' : 'published');
    $date = old('published_at', $post->published_at?->format('Y-m-d\TH:i'));
@endphp

@section('title', $editing ? 'Editar entrada' : 'Nueva entrada')

@section('breadcrumb')
    <a href="{{ route('admin.posts.index') }}">Blog</a>
    <x-admin.icon name="chevron-right" :size="14" />
    <span class="current">{{ $editing ? $post->title : 'Nueva entrada' }}</span>
@endsection

@section('content')
    <div class="page-header">
        <div>
            <h1>{{ $editing ? 'Editar entrada' : 'Nueva entrada' }}</h1>
            <p>Escribe la novedad, elige una imagen de portada y publícala cuando esté lista.</p>
        </div>
        @if ($editing)
            <div class="actions">
                <a href="{{ route('blog.show', $post) }}" target="_blank" rel="noopener" class="btn"><x-admin.icon name="eye" :size="16" /> {{ $post->isPublished() ? 'Ver en el sitio' : 'Vista previa' }}</a>
            </div>
        @endif
    </div>

    <form method="POST" action="{{ $editing ? route('admin.posts.update', $post) : route('admin.posts.store') }}" enctype="multipart/form-data" class="post-editor" data-track-changes>
        @csrf
        @if ($editing) @method('PUT') @endif

        <div class="post-editor-main">
            <div class="card">
                <div class="form-section">
                    <div class="field">
                        <label for="title">Título</label>
                        <input type="text" id="title" name="title" value="{{ old('title', $post->title) }}" required maxlength="200" class="input-lg @error('title') is-invalid @enderror" placeholder="Ej: Comenzaron las obras del Club House">
                    </div>
                    <div class="field">
                        <label for="excerpt">Resumen <span class="optional">(opcional, se muestra en el listado)</span></label>
                        <textarea id="excerpt" name="excerpt" rows="2" maxlength="300" style="min-height:70px" placeholder="Una o dos frases que inviten a leer.">{{ old('excerpt', $post->excerpt) }}</textarea>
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
                        <textarea id="body" name="body" rows="18" class="md-editor" placeholder="Escribe aquí el contenido. Deja una línea en blanco entre párrafos.">{{ old('body', $post->body) }}</textarea>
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
                        <label class="radio-card">
                            <input type="radio" name="status" value="published" @checked($status === 'published')>
                            <span><strong>Publicada</strong><small>Visible en el sitio desde la fecha indicada.</small></span>
                        </label>
                        <label class="radio-card">
                            <input type="radio" name="status" value="draft" @checked($status === 'draft')>
                            <span><strong>Borrador</strong><small>Solo la ven los usuarios del panel.</small></span>
                        </label>
                    </div>
                    <div class="field">
                        <label for="published_at">Fecha de publicación</label>
                        <input type="datetime-local" id="published_at" name="published_at" value="{{ $date }}">
                        <div class="help">Si pones una fecha futura, se publicará sola ese día.</div>
                    </div>
                </div>
                <div class="card-foot">
                    @if ($editing)
                        <button type="submit" form="delete-post" class="btn btn-danger-soft" style="margin-right:auto"><x-admin.icon name="trash" :size="15" /></button>
                    @endif
                    <button type="submit" class="btn btn-primary"><x-admin.icon name="save" :size="16" /> {{ $editing ? 'Guardar' : 'Crear entrada' }}</button>
                </div>
            </div>

            <div class="card">
                <div class="card-head"><h2>Imagen de portada</h2></div>
                <div class="card-body">
                    <label class="dropzone dropzone-cover">
                        <span class="thumb">
                            @if ($post->coverUrl())
                                <img src="{{ $post->coverUrl() }}" alt="">
                            @else
                                <x-admin.icon name="image" :size="26" />
                            @endif
                        </span>
                        <span class="text">
                            <strong><x-admin.icon name="upload" :size="15" /> {{ $post->cover ? 'Cambiar imagen' : 'Subir imagen' }}</strong>
                            <span>Horizontal · JPG, PNG o WebP · máx. 5 MB</span><br>
                            <span class="filename"></span>
                        </span>
                        <input type="file" name="cover" accept="image/jpeg,image/png,image/webp">
                    </label>
                    @if ($post->cover)
                        <label class="checkbox" style="margin-top:10px;font-size:13px;color:var(--danger)"><input type="checkbox" name="remove_cover" value="1"> Quitar imagen</label>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-head"><h2>Video de YouTube</h2></div>
                <div class="card-body">
                    <div class="field">
                        <label for="video" class="sr-only">Enlace del video</label>
                        <input type="url" id="video" name="video" value="{{ old('video', $post->video) }}" maxlength="255" placeholder="https://www.youtube.com/watch?v=..." @class(['is-invalid' => $errors->has('video')])>
                        <div class="help">Opcional. Se muestra arriba del texto, en lugar de la imagen.</div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-head"><h2>Dirección web</h2></div>
                <div class="card-body">
                    <div class="field">
                        <label for="slug" class="sr-only">Dirección</label>
                        <div class="slug-field">
                            <span>/blog/</span>
                            <input type="text" id="slug" name="slug" value="{{ old('slug', $post->slug) }}" placeholder="se-genera-sola" maxlength="200">
                        </div>
                        <div class="help">Déjalo vacío y se genera a partir del título.</div>
                    </div>
                </div>
            </div>
        </aside>
    </form>

    @if ($editing)
        <form id="delete-post" method="POST" action="{{ route('admin.posts.destroy', $post) }}" data-confirm="¿Eliminar esta entrada? No se puede deshacer.">
            @csrf
            @method('DELETE')
        </form>
    @endif
@endsection
