@extends('admin.layouts.app')

@section('title', 'Mensajes')

@section('content')
    <div class="page-header">
        <div>
            <h1>Mensajes</h1>
            <p>Consultas recibidas desde el formulario de contacto del sitio.</p>
        </div>
    </div>

    <div class="card">
        @if ($messages->isEmpty())
            <div class="empty">
                <span class="icon-chip"><x-admin.icon name="inbox" :size="24" /></span>
                <h3>No hay mensajes todavía</h3>
                <p>Cuando alguien complete el formulario de contacto aparecerá aquí.</p>
            </div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                    <tr><th>Remitente</th><th>Asunto</th><th class="hide-sm">Recibido</th><th></th></tr>
                    </thead>
                    <tbody>
                    @foreach ($messages as $m)
                        <tr @class(['unread' => ! $m->read_at])>
                            <td>
                                <a href="{{ route('admin.messages.show', $m) }}" class="row-link cell-main">
                                    @if (! $m->read_at)<span class="unread-dot" title="Sin leer"></span>@endif
                                    <div>
                                        <div class="title">{{ $m->name }}</div>
                                        <div class="sub">{{ $m->email }}@if ($m->phone) · {{ $m->phone }}@endif</div>
                                    </div>
                                </a>
                            </td>
                            <td>
                                <a href="{{ route('admin.messages.show', $m) }}" class="row-link">
                                    <span @style(['font-weight:600' => ! $m->read_at])>{{ $m->subject }}</span>
                                    @if ($m->message)<div class="sub muted" style="font-size:12.5px">{{ \Illuminate\Support\Str::limit($m->message, 70) }}</div>@endif
                                </a>
                            </td>
                            <td class="hide-sm muted" style="white-space:nowrap">{{ $m->created_at->diffForHumans() }}</td>
                            <td class="actions">
                                <a href="{{ route('admin.messages.show', $m) }}" class="btn-icon" title="Ver" aria-label="Ver"><x-admin.icon name="eye" :size="16" /></a>
                                <form method="POST" action="{{ route('admin.messages.destroy', $m) }}" data-confirm="¿Eliminar este mensaje?">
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
            <x-admin.pagination :paginator="$messages" />
        @endif
    </div>
@endsection
