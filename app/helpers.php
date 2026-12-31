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
     *      <ul {{ editable('residencia.razones', modal: true) }}>…</ul>  (se edita en una ventana)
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
    function content_lines(string $key, ?string $default = null): array
    {
        // $default solo se usa si el campo todavía no existe (base sin actualizar), no si se vació a propósito.
        $texto = Content::cached()->has($key) ? content($key) : $default;

        return array_values(array_filter(array_map('trim', preg_split('/\r?\n/', (string) $texto))));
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

if (! function_exists('texto')) {
    /**
     * Texto corto editable (títulos, botones, etiquetas de formularios).
     * Fuera del modo edición imprime el texto; en modo edición lo envuelve para editarlo con un clic.
     * Si el campo está vacío se usa $default, así la página nunca queda con huecos.
     * $reemplazos cambia marcadores como ":area" (ese texto se edita en una ventana, para no perder el marcador).
     *
     * Uso: <h3>{{ texto('contacto.horario_titulo', 'Horario de atención') }}</h3>
     */
    function texto(string $key, string $default = '', array $reemplazos = []): HtmlString
    {
        $value = (string) content($key, $default);
        if ($value === '') {
            $value = $default;
        }
        $shown = $reemplazos ? strtr($value, $reemplazos) : $value;

        if (! edit_mode()) {
            return new HtmlString(e($shown));
        }

        return new HtmlString('<span '.editable($key, modal: (bool) $reemplazos).'>'.e($shown).'</span>');
    }
}

if (! function_exists('mostrar')) {
    /**
     * ¿Se muestra este elemento opcional? Se oculta solo si el campo existe y se vació a propósito
     * en el panel. Si el campo todavía no existe (base sin actualizar), se muestra con su texto por defecto.
     */
    function mostrar(string $key): bool
    {
        $item = Content::cached()->get($key);

        return $item === null || filled($item['value'] ?? null);
    }
}

if (! function_exists('content_links')) {
    /**
     * Lista de enlaces editable, una línea por enlace: "Texto | /direccion".
     *
     * @return array<int, array{texto: string, url: string, externo: bool}>
     */
    function content_links(string $key, ?string $default = null): array
    {
        return array_values(array_filter(array_map(function (string $line) {
            [$texto, $url] = array_pad(array_map('trim', explode('|', $line, 2)), 2, '');
            if ($texto === '' || $url === '' || preg_match('#^\s*(javascript|data|vbscript):#i', $url)) {
                return null;
            }

            return ['texto' => $texto, 'url' => $url, 'externo' => (bool) preg_match('#^https?://#i', $url) && ! str_starts_with($url, url('/'))];
        }, content_lines($key, $default))));
    }
}

if (! function_exists('content_sectores')) {
    /**
     * Sectores atendidos, uno por línea: «Nombre | texto» o «Nombre | texto | enlace».
     * El enlace es opcional; si no es una dirección del sitio (/…, #…) o web (http…), se ignora.
     *
     * @return array<int, array{nombre: string, texto: string, url: ?string}>
     */
    function content_sectores(string $key, ?string $default = null): array
    {
        return array_values(array_filter(array_map(function (string $line) {
            [$nombre, $texto, $url] = array_pad(array_map('trim', explode('|', $line, 3)), 3, '');
            if ($nombre === '') {
                return null;
            }

            return ['nombre' => $nombre, 'texto' => $texto, 'url' => preg_match('~^(/(?!/)|#|https?://)~i', $url) ? $url : null];
        }, content_lines($key, $default))));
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
            'blog' => 'Blog',
            'articulos' => 'Artículos',
            'residencia' => 'Residencia legal y fiscal',
            'areas' => 'Páginas de cada área',
            'contacto' => 'Contacto',
            'menu' => 'Menú',
            'pie' => 'Pie de página',
            'textos' => 'Botones y textos comunes',
        ][$section] ?? \Illuminate\Support\Str::headline($section);
    }
}
