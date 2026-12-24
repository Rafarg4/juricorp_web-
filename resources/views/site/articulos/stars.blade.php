{{-- Calificación de 0 a 5 en estrellas. Variables: $valor (float), $size (opcional) --}}
@php $llenas = (int) round($valor); @endphp
<span class="stars" role="img" aria-label="{{ number_format($valor, 1, ',', '') }} de 5 estrellas">
    @for ($i = 1; $i <= 5; $i++)
        <x-admin.icon name="star" :size="$size ?? 16" :class="$i <= $llenas ? 'is-on' : ''" />
    @endfor
</span>
