<?php

namespace App\Support;

use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * Artículo jurídico tal como lo entrega la API del sistema JuriCorp.
 * No se guarda en la base de este sitio: se lee de la API en cada visita (la lista, con caché corta).
 */
final class Articulo
{
    public function __construct(
        public readonly int $id,
        public readonly string $nombre,
        public readonly string $descripcion,
        public readonly ?string $abogado,
        public readonly ?Carbon $fecha,
        public readonly ?string $documento,
        public readonly ?string $documentoUrl,
        public readonly float $promedio,
        public readonly int $totalComentarios,
    ) {}

    public static function fromApi(array $a, ?array $stats = null): self
    {
        return new self(
            id: (int) $a['id'],
            nombre: trim((string) ($a['nombre'] ?? '')),
            descripcion: trim((string) ($a['descripcion'] ?? '')),
            abogado: filled($a['abogado'] ?? null) ? trim($a['abogado']) : null,
            fecha: self::fecha($a['fecha_creacion'] ?? null),
            documento: $a['documento'] ?? null,
            documentoUrl: self::urlSegura($a['documento_url'] ?? null),
            promedio: (float) ($stats['promedio'] ?? $a['promedio_calificacion'] ?? 0),
            totalComentarios: (int) ($stats['total'] ?? $a['total_comentarios'] ?? 0),
        );
    }

    public function slug(): string
    {
        return Str::slug(Str::words($this->nombre, 10, '')) ?: 'articulo';
    }

    public function url(): string
    {
        return route('articulos.show', ['id' => $this->id, 'slug' => $this->slug()]);
    }

    /** La API separa los párrafos con dos espacios (o saltos de línea). */
    public function parrafos(): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R+|\s{2,}/u', $this->descripcion))));
    }

    public function resumen(int $largo = 180): string
    {
        return Str::limit(preg_replace('/\s+/u', ' ', $this->descripcion), $largo);
    }

    /** Tipo del archivo adjunto en mayúsculas (PDF, DOCX...) o null si no hay. */
    public function documentoTipo(): ?string
    {
        if (! $this->documentoUrl) {
            return null;
        }
        $ext = pathinfo((string) ($this->documento ?: parse_url($this->documentoUrl, PHP_URL_PATH)), PATHINFO_EXTENSION);

        return $ext !== '' ? Str::upper($ext) : null;
    }

    private static function fecha(?string $valor): ?Carbon
    {
        try {
            return filled($valor) ? Carbon::parse($valor) : null;
        } catch (\Throwable) {
            return null;
        }
    }

    /** Solo se enlazan direcciones http(s): evita "javascript:" u otros esquemas llegados de la API. */
    private static function urlSegura(?string $url): ?string
    {
        return is_string($url) && preg_match('#^https?://#i', $url) ? $url : null;
    }
}
