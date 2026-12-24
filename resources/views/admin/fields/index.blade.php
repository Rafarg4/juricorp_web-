@extends('admin.layouts.app')

@section('title', 'Campos editables')

@section('content')
    <div class="page-header">
        <div>
            <h1>Campos editables</h1>
            <p>Define qué puede modificar el administrador. En Blade usa <code>@{{ content('clave') }}</code>.</p>
        </div>
        <div class="actions">
            <a href="{{ route('admin.fields.create') }}" class="btn btn-primary"><x-admin.icon name="plus" :size="16" /> Nuevo campo</a>
        </div>
    </div>

    @forelse ($fields as $section => $items)
        <div class="card">
            <div class="card-head">
                <span class="icon-chip sm"><x-admin.icon :name="\App\Support\Icon::forSection($section)" :size="17" /></span>
                <div>
                    <h2>{{ section_label($section) }}</h2>
                    <p>{{ $section }} · {{ $items->count() }} {{ $items->count() === 1 ? 'campo' : 'campos' }}</p>
                </div>
                <div class="right">
                    <a href="{{ route('admin.fields.create', ['section' => $section]) }}" class="btn btn-sm"><x-admin.icon name="plus" :size="14" /> <span class="hide-sm">Agregar</span></a>
                </div>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                    <tr><th>Campo</th><th>Clave</th><th class="hide-sm">Tipo</th><th class="hide-sm">Orden</th><th></th></tr>
                    </thead>
                    <tbody>
                    @foreach ($items as $field)
                        <tr>
                            <td>
                                <div class="cell-main">
                                    <span class="icon-chip sm sky"><x-admin.icon :name="$field->type->icon()" :size="15" /></span>
                                    <span class="title">{{ $field->label }}</span>
                                </div>
                            </td>
                            <td><code>{{ $field->key }}</code></td>
                            <td class="hide-sm"><span class="pill">{{ $field->type->label() }}</span></td>
                            <td class="hide-sm muted">{{ $field->sort }}</td>
                            <td class="actions">
                                <a href="{{ route('admin.fields.edit', $field) }}" class="btn-icon" title="Editar" aria-label="Editar"><x-admin.icon name="pencil" :size="16" /></a>
                                <form method="POST" action="{{ route('admin.fields.destroy', $field) }}" data-confirm="¿Eliminar el campo «{{ $field->label }}»? Se perderá su valor.">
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
        </div>
    @empty
        <div class="card">
            <div class="empty">
                <span class="icon-chip"><x-admin.icon name="sliders" :size="24" /></span>
                <h3>No hay campos todavía</h3>
                <p>Crea el primer campo editable de tu sitio.</p>
                <a href="{{ route('admin.fields.create') }}" class="btn btn-primary"><x-admin.icon name="plus" :size="16" /> Nuevo campo</a>
            </div>
        </div>
    @endforelse
@endsection
