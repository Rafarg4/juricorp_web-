@extends('admin.layouts.app')

@section('title', 'Contenido')

@section('content')
    <div class="page-header">
        <div>
            <h1>Contenido del sitio</h1>
            <p>Elige una sección para editar sus textos e imágenes.</p>
        </div>
        @if (auth()->user()->isDeveloper())
            <div class="actions">
                <a href="{{ route('admin.fields.create') }}" class="btn"><x-admin.icon name="plus" :size="16" /> Nuevo campo</a>
            </div>
        @endif
    </div>

    @if ($sections->isEmpty())
        <div class="card">
            <div class="empty">
                <span class="icon-chip"><x-admin.icon name="layers" :size="24" /></span>
                <h3>Aún no hay secciones</h3>
                <p>Un desarrollador debe definir los campos editables del sitio.</p>
            </div>
        </div>
    @else
        <div class="grid grid-sections">
            @foreach ($sections as $section => $fields)
                @php($types = $fields->groupBy(fn ($f) => $f->type->value))
                <a href="{{ route('admin.contents.edit', $section) }}" class="card section-card">
                    <div class="top">
                        <span class="icon-chip"><x-admin.icon :name="\App\Support\Icon::forSection($section)" :size="20" /></span>
                        <div>
                            <h3>{{ section_label($section) }}</h3>
                            <div class="meta">{{ $fields->count() }} {{ $fields->count() === 1 ? 'campo' : 'campos' }}</div>
                        </div>
                        <span class="go"><x-admin.icon name="chevron-right" /></span>
                    </div>
                    <div class="type-pills">
                        @foreach ($types as $items)
                            <span class="pill"><x-admin.icon :name="$items->first()->type->icon()" /> {{ $items->count() }} {{ mb_strtolower($items->first()->type->label()) }}</span>
                        @endforeach
                    </div>
                    <div class="meta">
                        <x-admin.icon name="clock" :size="13" /> Actualizado {{ $fields->max('updated_at')?->diffForHumans() }}
                    </div>
                </a>
            @endforeach
        </div>
    @endif
@endsection
