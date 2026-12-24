@extends('admin.layouts.app')

@section('title', 'Usuarios')

@section('content')
    <div class="page-header">
        <div>
            <h1>Usuarios</h1>
            <p>Personas con acceso al panel de administración.</p>
        </div>
        <div class="actions">
            <a href="{{ route('admin.users.create') }}" class="btn btn-primary"><x-admin.icon name="plus" :size="16" /> Nuevo usuario</a>
        </div>
    </div>

    <div class="card">
        <div class="table-wrap">
            <table>
                <thead>
                <tr><th>Usuario</th><th>Rol</th><th class="hide-sm">Estado</th><th></th></tr>
                </thead>
                <tbody>
                @foreach ($users as $u)
                    @php($initials = collect(explode(' ', $u->name))->filter()->take(2)->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode(''))
                    <tr>
                        <td>
                            <div class="cell-main">
                                <div @class(['avatar', 'dev' => $u->isDeveloper()])>{{ $initials }}</div>
                                <div>
                                    <div class="title">{{ $u->name }} @if($u->is(auth()->user()))<span class="muted" style="font-weight:400">(tú)</span>@endif</div>
                                    <div class="sub">{{ $u->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span @class(['badge', 'badge-dev' => $u->isDeveloper()])>
                                <x-admin.icon :name="$u->isDeveloper() ? 'code' : 'shield'" /> {{ $u->role->label() }}
                            </span>
                        </td>
                        <td class="hide-sm">
                            @if ($u->is_active)
                                <span class="badge badge-green"><span class="dot"></span> Activo</span>
                            @else
                                <span class="badge badge-gray"><span class="dot"></span> Inactivo</span>
                            @endif
                        </td>
                        <td class="actions">
                            <a href="{{ route('admin.users.edit', $u) }}" class="btn-icon" title="Editar" aria-label="Editar"><x-admin.icon name="pencil" :size="16" /></a>
                            @unless ($u->is(auth()->user()))
                                <form method="POST" action="{{ route('admin.users.destroy', $u) }}" data-confirm="¿Eliminar a {{ $u->name }}?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-icon danger" title="Eliminar" aria-label="Eliminar"><x-admin.icon name="trash" :size="16" /></button>
                                </form>
                            @endunless
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
