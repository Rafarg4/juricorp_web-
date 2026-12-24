<?php

use App\Models\Content;
use Illuminate\Support\HtmlString;

if (! function_exists('content')) {
    /**
     * Obtiene un texto/imagen editable desde el panel.
     * Uso en Blade: {{ content('inicio.titulo', 'Texto por defecto') }}
     */
    function content(string $key, ?string $default = null): ?string
    {
        return Content::read($key, $default);
    }
}

if (! function_exists('edit_mode')) {
    /**
     * ¿Se está viendo el sitio en "modo edición"? (usuario del panel + ?editar=1)
     */
    function edit_mode(): bool
    {
        return request()->boolean('editar') && auth()->check() && auth()->user()->is_active;
    }
}

if (! function_exists('editable')) {
    /**
     * Atributos para editar un contenido directamente sobre la página.
     * Fuera del modo edición no imprime nada.
     *
     * Uso: <h2 {{ editable('proyectos.titulo') }}>{{ content('proyectos.titulo') }}</h2>
     *      <ul {{ editable('prepago.condiciones', modal: true) }}>…</ul>  (se edita en una ventana)
     */
    function editable(string $key, bool $modal = false): HtmlString
    {
        if (! edit_mode()) {
            return new HtmlString('');
        }

        $item = Content::cached()->get($key, []);
        $attrs = sprintf(
            'data-edit="%s" data-type="%s" data-label="%s"',
            e($key),
            e($item['type'] ?? 'text'),
            e($item['label'] ?? $key),
        );

        if ($modal) {
            $attrs .= sprintf(' data-modal data-value="%s"', e($item['value'] ?? ''));
        }

        return new HtmlString($attrs);
    }
}

if (! function_exists('editable_link')) {
    /**
     * Atributos para cambiar el destino de un enlace/botón en modo edición.
     */
    function editable_link(string $key): HtmlString
    {
        if (! edit_mode()) {
            return new HtmlString('');
        }

        $item = Content::cached()->get($key, []);

        return new HtmlString(sprintf(
            'data-edit-link="%s" data-link-value="%s" data-label="%s"',
            e($key),
            e($item['value'] ?? ''),
            e($item['label'] ?? $key),
        ));
    }
}

if (! function_exists('content_gallery')) {
    /**
     * Imágenes de una galería editable.
     *
     * @return array<int, array{path: string, url: string}>
     */
    function content_gallery(string $key): array
    {
        return Content::galleryOf($key);
    }
}

if (! function_exists('content_lines')) {
    /**
     * Un texto largo dividido por líneas (para listas editables).
     *
     * @return array<int, string>
     */
    function content_lines(string $key): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\r?\n/', (string) content($key)))));
    }
}

if (! function_exists('markdown')) {
    /**
     * Markdown simple (negritas, listas, subtítulos, enlaces, imágenes) a HTML seguro: el HTML escrito a mano se descarta.
     */
    function markdown(?string $text): HtmlString
    {
        return new HtmlString(\Illuminate\Support\Str::markdown((string) $text, [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ]));
    }
}

if (! function_exists('content_md')) {
    /** Un texto largo editable escrito en Markdown, ya convertido a HTML. */
    function content_md(string $key): HtmlString
    {
        return markdown(content($key));
    }
}

if (! function_exists('youtube_id')) {
    /** Id del video de un enlace de YouTube (watch, youtu.be, embed, shorts), o null. */
    function youtube_id(?string $url): ?string
    {
        return $url && preg_match('~(?:youtube(?:-nocookie)?\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/)|youtu\.be/)([A-Za-z0-9_-]{11})~', $url, $m) ? $m[1] : null;
    }
}

if (! function_exists('tel_href')) {
    /** "071 208 538" → "+59571208538" para enlaces tel: (Paraguay). */
    function tel_href(?string $phone): string
    {
        $digits = preg_replace('/\D/', '', (string) $phone);

        return $digits === '' ? '' : '+'.(str_starts_with($digits, '595') ? $digits : '595'.ltrim($digits, '0'));
    }
}

if (! function_exists('section_label')) {
    /** Nombre legible de una sección de contenidos (menú del panel). */
    function section_label(string $section): string
    {
        return [
            'general' => 'General',
            'portada' => 'Inicio · Portada',
            'inicio' => 'Inicio · Secciones',
            'nosotros' => 'Nosotros',
            'prepago' => 'Servicio jurídico prepago',
            'medicos' => 'Médicos y odontólogos',
            'blog' => 'Blog',
            'contacto' => 'Contacto',
            'pie' => 'Pie de página',
        ][$section] ?? \Illuminate\Support\Str::headline($section);
    }
}
