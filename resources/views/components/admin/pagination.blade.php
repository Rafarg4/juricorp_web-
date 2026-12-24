@props(['paginator'])
@if ($paginator->hasPages())
    <div class="pagination-wrap">
        <nav aria-label="Paginación">
            <span>Mostrando {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} de {{ $paginator->total() }}</span>
            <span style="display:flex;gap:8px">
                @if ($paginator->onFirstPage())
                    <span class="btn btn-sm" style="opacity:.5;pointer-events:none"><x-admin.icon name="arrow-left" :size="14" /> Anterior</span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" class="btn btn-sm"><x-admin.icon name="arrow-left" :size="14" /> Anterior</a>
                @endif
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" class="btn btn-sm">Siguiente <x-admin.icon name="chevron-right" :size="14" /></a>
                @else
                    <span class="btn btn-sm" style="opacity:.5;pointer-events:none">Siguiente <x-admin.icon name="chevron-right" :size="14" /></span>
                @endif
            </span>
        </nav>
    </div>
@endif
