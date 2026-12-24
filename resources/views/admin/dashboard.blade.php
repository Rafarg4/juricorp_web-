@extends('admin.layouts.app')

@section('title', 'Inicio')

@section('content')
    <div class="hero-card">
        <div>
            <h1>Hola, {{ \Illuminate\Support\Str::of(auth()->user()->name)->explode(' ')->first() }} 👋</h1>
            <p>Desde aquí puedes modificar los textos e imágenes del sitio, las áreas de práctica y el blog.</p>
        </div>
        <a href="{{ route('admin.contents.index') }}" class="btn">
            <x-admin.icon name="pencil" :size="16" /> Editar contenido
        </a>
    </div>

    <div class="grid grid-stats">
        @foreach ($stats as $stat)
            <div class="card stat-card">
                <span class="icon-chip {{ $stat['color'] }}"><x-admin.icon :name="$stat['icon']" :size="20" /></span>
                <div>
                    <div class="stat-value">{{ $stat['value'] }}</div>
                    <div class="stat-label">{{ $stat['label'] }}</div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="card">
        <div class="card-head">
            <span class="icon-chip sm rose"><x-admin.icon name="inbox" :size="17" /></span>
            <div>
                <h2>Últimos mensajes</h2>
                <p>Consultas del formulario de contacto</p>
            </div>
            <div class="right"><a href="{{ route('admin.messages.index') }}" class="btn btn-sm">Ver todos</a></div>
        </div>
        @if ($messages->isEmpty())
            <div class="empty" style="padding:36px 24px">
                <p style="margin:0">Todavía no llegaron mensajes.</p>
            </div>
        @else
            <ul class="activity">
                @foreach ($messages as $m)
                    <li>
                        <div class="avatar">{{ mb_strtoupper(mb_substr($m->name, 0, 1)) }}</div>
                        <div class="what">
                            <div class="title">{{ $m->subject }} @if(! $m->read_at)<span class="badge" style="margin-left:6px">Nuevo</span>@endif</div>
                            <div class="sub">{{ $m->name }} · {{ $m->email }}</div>
                        </div>
                        <span class="when hide-sm"><x-admin.icon name="clock" :size="13" /> {{ $m->created_at->diffForHumans() }}</span>
                        <a href="{{ route('admin.messages.show', $m) }}" class="btn-icon" title="Ver" aria-label="Ver"><x-admin.icon name="eye" :size="16" /></a>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>

    <div class="card">
        <div class="card-head">
            <span class="icon-chip sm"><x-admin.icon name="clock" :size="17" /></span>
            <div>
                <h2>Actividad reciente</h2>
                <p>Últimos campos modificados</p>
            </div>
        </div>
        @if ($recent->isEmpty())
            <div class="empty">
                <span class="icon-chip"><x-admin.icon name="layers" :size="24" /></span>
                <h3>Sin contenidos todavía</h3>
                <p>Cuando se definan campos editables aparecerán aquí.</p>
            </div>
        @else
            <ul class="activity">
                @foreach ($recent as $item)
                    <li>
                        <span class="icon-chip sm sky"><x-admin.icon :name="$item->type->icon()" :size="16" /></span>
                        <div class="what">
                            <div class="title">{{ $item->label }}</div>
                            <div class="sub">{{ section_label($item->section) }} · {{ $item->type->label() }}</div>
                        </div>
                        <span class="when hide-sm"><x-admin.icon name="clock" :size="13" /> {{ $item->updated_at?->diffForHumans() }}</span>
                        <a href="{{ route('admin.contents.edit', $item->section) }}" class="btn-icon" title="Editar" aria-label="Editar">
                            <x-admin.icon name="pencil" :size="16" />
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
@endsection
