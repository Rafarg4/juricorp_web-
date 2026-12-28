{{--
    Tarjeta de plan. Usa los campos {plan}_nombre / _precio / _periodo / _beneficios / _etiqueta (opcional) / _detalle (opcional).
    Variables: $plan (ej. 'prepago.plan1'), $link (opcional, botón "Ver detalles"), $showDetail (bool)
--}}
@php
    $badge = content("{$plan}_etiqueta");
    $detail = ($showDetail ?? false) ? content("{$plan}_detalle") : null;
@endphp
<article @class(['plan-card', 'reveal', 'is-featured' => filled($badge)])>
    @if ($badge)<span class="plan-badge" {{ editable("{$plan}_etiqueta") }}>{{ $badge }}</span>@endif
    <h3 class="plan-name" {{ editable("{$plan}_nombre") }}>{{ content("{$plan}_nombre") }}</h3>
    <div class="plan-price">
        <small>Gs.</small>
        <strong {{ editable("{$plan}_precio") }}>{{ content("{$plan}_precio") }}</strong>
        <span {{ editable("{$plan}_periodo") }}>{{ content("{$plan}_periodo") }}</span>
    </div>
    <ul class="plan-list" {{ editable("{$plan}_beneficios", modal: true) }}>
        @foreach (content_lines("{$plan}_beneficios") as $item)
            <li><x-admin.icon name="check-circle" :size="18" /> <span>{{ $item }}</span></li>
        @endforeach
    </ul>
    @if ($detail || edit_mode() && ($showDetail ?? false))
        <details class="plan-detail">
            <summary>{{ texto('textos.plan_cobertura', 'Ver cobertura completa') }} <x-admin.icon name="chevron-down" :size="16" /></summary>
            <div class="prose prose-sm" {{ editable("{$plan}_detalle", modal: true) }}>{{ content_md("{$plan}_detalle") }}</div>
        </details>
    @endif
    <div class="plan-actions">
        @isset($link)
            <a href="{{ $link }}" class="btn btn-outline btn-block">{{ texto('textos.plan_detalles', 'Ver detalles') }} <x-admin.icon name="arrow-right" :size="16" /></a>
        @endisset
        <a href="#contacto" class="btn btn-primary btn-block">{{ texto('textos.plan_boton', 'Quiero este plan') }}</a>
    </div>
</article>
