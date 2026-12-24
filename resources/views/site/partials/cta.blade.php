{{--
    Llamado a la acción al final de una página. Usa {prefix}.cta_titulo / _texto / _boton / _enlace
--}}
@if (content("$prefix.cta_titulo"))
    <section class="section section-tight">
        <div class="container">
            <div class="cta-band reveal">
                <div>
                    <h2 {{ editable("$prefix.cta_titulo") }}>{{ content("$prefix.cta_titulo") }}</h2>
                    @if (content("$prefix.cta_texto"))<p {{ editable("$prefix.cta_texto") }}>{{ content("$prefix.cta_texto") }}</p>@endif
                </div>
                @if (content("$prefix.cta_boton"))
                    <a href="{{ content("$prefix.cta_enlace", '#contacto') }}" class="btn btn-light btn-lg" {{ editable_link("$prefix.cta_enlace") }}>
                        <span {{ editable("$prefix.cta_boton") }}>{{ content("$prefix.cta_boton") }}</span> <x-admin.icon name="arrow-right" :size="18" />
                    </a>
                @endif
            </div>
        </div>
    </section>
@endif
