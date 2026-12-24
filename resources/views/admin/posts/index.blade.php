@extends('admin.layouts.app')

@section('title', 'Blog')

@section('content')
    <div class="page-header">
        <div>
            <h1>Blog</h1>
            <p>Noticias y novedades que se muestran en la página Blog del sitio.</p>
        </div>
        <div class="actions">
            <a href="{{ route('blog.index') }}" target="_blank" rel="noopener" class="btn"><x-admin.icon name="globe" :size="16" /> Ver blog</a>
            <a href="{{ route('admin.posts.create') }}" class="btn btn-primary"><x-admin.icon name="plus" :size="16" /> Nueva entrada</a>
        </div>
    </div>

    <div class="card">
        @if ($posts->isEmpty())
            <div class="empty">
                <span class="icon-chip"><x-admin.icon name="file-text" :size="24" /></span>
                <h3>Todavía no hay entradas</h3>
                <p>Escribe la primera novedad para tu sitio.</p>
                <a href="{{ route('admin.posts.create') }}" class="btn btn-primary"><x-admin.icon name="plus" :size="16" /> Nueva entrada</a>
            </div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                    <tr><th>Entrada</th><th>Estado</th><th class="hide-sm">Fecha</th><th></th></tr>
                    </thead>
                    <tbody>
                    @foreach ($posts as $post)
                        <tr>
                            <td>
                                <a href="{{ route('admin.posts.edit', $post) }}" class="row-link cell-main">
                                    @if ($post->coverUrl())
                                        <img src="{{ $post->coverUrl() }}" alt="" class="post-thumb">
                                    @else
                                        <span class="icon-chip sm"><x-admin.icon name="file-text" :size="16" /></span>
                                    @endif
                                    <div>
                                        <div class="title">{{ $post->title }}</div>
                                        <div class="sub">{{ \Illuminate\Support\Str::limit($post->summary(), 70) }}</div>
                                    </div>
                                </a>
                            </td>
                            <td>
                                @if ($post->isPublished())
                                    <span class="badge badge-green"><span class="dot"></span> Publicada</span>
                                @elseif ($post->isScheduled())
                                    <span class="badge"><x-admin.icon name="clock" /> Programada</span>
                                @else
                                    <span class="badge badge-gray"><span class="dot"></span> Borrador</span>
                                @endif
                            </td>
                            <td class="hide-sm muted" style="white-space:nowrap">{{ $post->published_at?->format('d/m/Y H:i') ?? '—' }}</td>
                            <td class="actions">
                                <a href="{{ route('blog.show', $post) }}" target="_blank" rel="noopener" class="btn-icon" title="Ver en el sitio" aria-label="Ver en el sitio"><x-admin.icon name="eye" :size="16" /></a>
                                <a href="{{ route('admin.posts.edit', $post) }}" class="btn-icon" title="Editar" aria-label="Editar"><x-admin.icon name="pencil" :size="16" /></a>
                                <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" data-confirm="¿Eliminar la entrada «{{ $post->title }}»?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-icon danger" title="Eliminar" aria-label="Eliminar"><x-admin.icon name="trash" :size="16" /></button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <x-admin.pagination :paginator="$posts" />
        @endif
    </div>
@endsection
