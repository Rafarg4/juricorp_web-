@extends('admin.layouts.app')

@section('title', 'Suscriptores')

@section('content')
    <div class="page-header">
        <div>
            <h1>Suscriptores</h1>
            <p>Personas que se suscribieron a las novedades desde el pie de página.</p>
        </div>
        @if ($subscribers->total())
            <div class="actions">
                <a href="{{ route('admin.subscribers.export') }}" class="btn"><x-admin.icon name="download" :size="16" /> Exportar a Excel (CSV)</a>
            </div>
        @endif
    </div>

    <div class="card">
        @if ($subscribers->isEmpty())
            <div class="empty">
                <span class="icon-chip"><x-admin.icon name="mail" :size="24" /></span>
                <h3>Todavía no hay suscriptores</h3>
                <p>Los emails del formulario de suscripción aparecerán aquí.</p>
            </div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                    <tr><th>Email</th><th class="hide-sm">Fecha</th><th></th></tr>
                    </thead>
                    <tbody>
                    @foreach ($subscribers as $s)
                        <tr>
                            <td>
                                <div class="cell-main">
                                    <span class="icon-chip sm"><x-admin.icon name="mail" :size="15" /></span>
                                    <a href="mailto:{{ $s->email }}">{{ $s->email }}</a>
                                </div>
                            </td>
                            <td class="hide-sm muted">{{ $s->created_at->format('d/m/Y H:i') }}</td>
                            <td class="actions">
                                <form method="POST" action="{{ route('admin.subscribers.destroy', $s) }}" data-confirm="¿Eliminar a {{ $s->email }}?">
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
            <x-admin.pagination :paginator="$subscribers" />
        @endif
    </div>
@endsection
