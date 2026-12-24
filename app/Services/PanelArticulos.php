<?php

namespace App\Services;

use App\Support\Articulo;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Lee los artículos jurídicos del sistema JuriCorp por su API.
 * Los artículos se cargan, editan y dan de baja en el sistema (empresa Jurídico → Artículos).
 *
 *   GET  {url}/articulos                    lista (solo ACTIVOS) con promedio y total de comentarios
 *   GET  {url}/articulos/{id}               artículo + comentarios + stats
 *   POST {url}/articulos/{id}/comentarios   nuevo comentario (cabecera X-Api-Token)
 */
class PanelArticulos
{
    /**
     * Artículos activos, del más nuevo al más viejo.
     * Devuelve null si el sistema no responde (para mostrar un aviso distinto a "no hay artículos").
     */
    public function todos(): ?Collection
    {
        $clave = 'panel:articulos';
        $datos = Cache::get($clave);

        if ($datos === null) {
            $datos = $this->get('articulos');
            if ($datos === null) {
                return null; // los errores no se guardan en caché
            }
            Cache::put($clave, $datos, config('services.panel.cache', 60));
        }

        return collect($datos['data'] ?? [])
            ->filter(fn ($a) => is_array($a) && isset($a['id']))
            ->map(fn (array $a) => Articulo::fromApi($a))
            ->sortByDesc(fn (Articulo $a) => $a->fecha?->getTimestamp() ?? 0)
            ->values();
    }

    /**
     * Un artículo con sus comentarios. Sin caché: así un comentario nuevo se ve al recargar.
     *
     * @return array{articulo: Articulo, comentarios: Collection}|null  null si no existe o el sistema no responde
     */
    public function buscar(int $id): ?array
    {
        $datos = $this->get("articulos/{$id}");

        if (! isset($datos['articulo']['id'])) {
            return null;
        }

        $comentarios = collect($datos['comentarios'] ?? [])
            ->filter(fn ($c) => is_array($c) && filled($c['comentario'] ?? null))
            ->map(fn (array $c) => (object) [
                'autor' => trim((string) ($c['autor'] ?? 'Anónimo')),
                'comentario' => trim((string) $c['comentario']),
                'calificacion' => max(0, min(5, (int) ($c['calificacion'] ?? 0))),
                'fecha' => rescue(fn () => \Illuminate\Support\Carbon::parse($c['fecha_creacion']), null, false),
            ])
            ->values();

        return [
            'articulo' => Articulo::fromApi($datos['articulo'], $datos['stats'] ?? null),
            'comentarios' => $comentarios,
        ];
    }

    /**
     * Envía un comentario al sistema.
     *
     * @return array{ok: bool, status: int, message: ?string, errors: array}
     */
    public function comentar(int $id, string $autor, string $comentario, int $calificacion): array
    {
        try {
            $response = Http::acceptJson()
                ->timeout(10)
                ->withHeaders(['X-Api-Token' => (string) config('services.panel.token')])
                ->post($this->url("articulos/{$id}/comentarios"), [
                    'autor' => $autor,
                    'comentario' => $comentario,
                    'calificacion' => $calificacion,
                ]);
        } catch (\Throwable $e) {
            Log::warning('Sistema JuriCorp sin respuesta al enviar comentario', ['error' => $e->getMessage()]);

            return ['ok' => false, 'status' => 503, 'message' => null, 'errors' => []];
        }

        if ($response->successful()) {
            return ['ok' => true, 'status' => $response->status(), 'message' => null, 'errors' => []];
        }

        if (! in_array($response->status(), [404, 422], true)) {
            Log::warning('Sistema JuriCorp rechazó el comentario', ['status' => $response->status(), 'body' => mb_substr($response->body(), 0, 500)]);
        }

        return [
            'ok' => false,
            'status' => $response->status(),
            'message' => is_string($response->json('message')) ? $response->json('message') : null,
            'errors' => is_array($response->json('errors')) ? $response->json('errors') : [],
        ];
    }

    /** GET a la API. Devuelve null si no responde o da error. */
    private function get(string $ruta): ?array
    {
        try {
            $response = Http::acceptJson()->timeout(10)->get($this->url($ruta));
        } catch (\Throwable $e) {
            Log::warning('Sistema JuriCorp sin respuesta', ['ruta' => $ruta, 'error' => $e->getMessage()]);

            return null;
        }

        if (! $response->successful()) {
            if ($response->status() !== 404) {
                Log::warning('Sistema JuriCorp respondió con error', ['ruta' => $ruta, 'status' => $response->status()]);
            }

            return null;
        }

        $json = $response->json();

        return is_array($json) ? $json : null;
    }

    private function url(string $ruta): string
    {
        return rtrim((string) config('services.panel.url'), '/').'/'.$ruta;
    }
}
