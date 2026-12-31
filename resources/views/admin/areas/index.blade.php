@extends('admin.layouts.app')

@section('title', 'Áreas de práctica')

@section('content')
    <div class="page-header">
        <div>
            <h1>Áreas de práctica</h1>
            <p>Cada área tiene su propia página en el sitio. Las marcadas «En portada» se muestran en el inicio.</p>
        </div>
        <div class="actions">
            <a href="{{ route('admin.areas.create') }}" class="btn btn-primary"><x-admin.icon name="plus" :size="16" /> Nueva área</a>
        </div>
    </div>

    <div class="card">
        @if ($areas->isEmpty())
            <div class="empty">
                <span class="icon-chip"><x-admin.icon name="layers" :size="24" /></span>
                <h3>Todavía no hay áreas</h3>
                <p>Crea la primera área de práctica del estudio.</p>
                <a href="{{ route('admin.areas.create') }}" class="btn btn-primary"><x-admin.icon name="plus" :size="16" /> Nueva área</a>
            </div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                    <tr><th>Área</th><th>Estado</th><th class="hide-sm">Dirección</th><th></th></tr>
                    </thead>
                    <tbody>
                    @foreach ($areas as $area)
                        @foreach ([$area, ...$area->children] as $fila)
                            @php $esSub = $fila->parent_id !== null; @endphp
                            <tr>
                                <td>
                                    <a href="{{ route('admin.areas.edit', $fila) }}" class="row-link cell-main" @if ($esSub) style="padding-left:34px" @endif>
                                        @if ($fila->imageUrl())
                                            <img src="{{ $fila->imageUrl() }}" alt="" class="post-thumb">
                                        @else
                                            <span class="icon-chip sm"><x-admin.icon name="layers" :size="16" /></span>
                                        @endif
                                        <div>
                                            <div class="title">@if ($esSub)<span class="muted">↳</span> @endif{{ $fila->title }}</div>
                                            <div class="sub">@if ($fila->grupo)<strong>{{ $fila->grupo }}</strong> · @endif{{ \Illuminate\Support\Str::limit($fila->summary(), 70) }}</div>
                                        </div>
                                    </a>
                                </td>
                                <td>
                                    @if ($fila->active)
                                        <span class="badge badge-green"><span class="dot"></span> Publicada</span>
                                    @else
                                        <span class="badge badge-gray"><span class="dot"></span> Oculta</span>
                                    @endif
                                    @if ($fila->featured && $fila->active && ! $esSub)<span class="badge">En portada</span>@endif
                                </td>
                                <td class="hide-sm muted">/{{ $fila->slug }}</td>
                                <td class="actions">
                                    <a href="{{ $fila->url() }}" target="_blank" rel="noopener" class="btn-icon" title="Ver en el sitio" aria-label="Ver en el sitio"><x-admin.icon name="eye" :size="16" /></a>
                                    <a href="{{ route('admin.areas.edit', $fila) }}" class="btn-icon" title="Editar" aria-label="Editar"><x-admin.icon name="pencil" :size="16" /></a>
                                    <form method="POST" action="{{ route('admin.areas.destroy', $fila) }}" data-confirm="¿Eliminar el área «{{ $fila->title }}»?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-icon danger" title="Eliminar" aria-label="Eliminar"><x-admin.icon name="trash" :size="16" /></button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
