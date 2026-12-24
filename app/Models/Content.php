<?php

namespace App\Models;

use App\Enums\ContentType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

#[Fillable(['section', 'key', 'label', 'type', 'value', 'help', 'sort'])]
class Content extends Model
{
    public const CACHE_KEY = 'site_contents';

    protected function casts(): array
    {
        return [
            'type' => ContentType::class,
            'sort' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget(self::CACHE_KEY));
        static::deleted(fn () => Cache::forget(self::CACHE_KEY));
    }

    /**
     * Todos los contenidos indexados por clave (cacheados hasta que se edite alguno).
     *
     * Se guarda como array plano: Laravel 13 no deserializa objetos desde la caché.
     *
     * @return Collection<string, array{type: string, value: ?string, label: string}>
     */
    public static function cached(): Collection
    {
        return collect(Cache::rememberForever(self::CACHE_KEY, fn () => static::query()
            ->get(['key', 'type', 'value', 'label'])
            ->mapWithKeys(fn (self $c) => [$c->key => ['type' => $c->type->value, 'value' => $c->value, 'label' => $c->label]])
            ->all()));
    }

    /**
     * Valor público de un contenido. Las imágenes, videos y PDF devuelven su URL.
     */
    public static function read(string $key, ?string $default = null): ?string
    {
        $item = static::cached()->get($key);
        $value = $item['value'] ?? null;

        if ($value === null || $value === '') {
            return $default;
        }

        if (ContentType::tryFrom($item['type'] ?? '')?->isFile()) {
            return static::imageUrl($value);
        }

        return $value;
    }

    /**
     * Imágenes de una galería.
     *
     * @return array<int, array{path: string, url: string}>
     */
    public static function galleryOf(string $key): array
    {
        $paths = static::decodeGallery(static::cached()->get($key)['value'] ?? null);

        return array_map(fn (string $p) => ['path' => $p, 'url' => static::imageUrl($p)], $paths);
    }

    /** @return array<int, string> */
    public static function decodeGallery(?string $value): array
    {
        $paths = json_decode((string) $value, true);

        return is_array($paths) ? array_values(array_filter($paths, 'is_string')) : [];
    }

    public static function imageUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://', '/'])) {
            return $path;
        }

        return asset('uploads/'.$path);
    }

    /**
     * ¿La ruta es un archivo subido al disco public?
     * Las que empiezan con "/" (ej. /img/home/logo.png) son archivos por defecto de public/ y nunca se borran.
     */
    public static function isUploadedPath(?string $path): bool
    {
        return $path && ! Str::startsWith($path, ['http://', 'https://', '/']);
    }

    public function isUploadedFile(): bool
    {
        return $this->type->isFile() && static::isUploadedPath($this->value);
    }

    /** @return array<int, string> */
    public function galleryPaths(): array
    {
        return static::decodeGallery($this->value);
    }

    /** Agrega imágenes a la galería (sin guardar). */
    public function addToGallery(UploadedFile ...$files): void
    {
        $paths = $this->galleryPaths();
        foreach ($files as $file) {
            $paths[] = $file->store('contents', 'public');
        }
        $this->value = json_encode(array_values($paths), JSON_UNESCAPED_SLASHES);
    }

    /** Quita imágenes de la galería y borra las subidas (sin guardar). */
    public function removeFromGallery(array $remove): void
    {
        $paths = $this->galleryPaths();
        foreach ($paths as $i => $path) {
            if (in_array($path, $remove, true)) {
                if (static::isUploadedPath($path)) {
                    Storage::disk('public')->delete($path);
                }
                unset($paths[$i]);
            }
        }
        $this->value = $paths ? json_encode(array_values($paths), JSON_UNESCAPED_SLASHES) : null;
    }

    /** Borra del disco los archivos subidos de este contenido (imagen, video, PDF o galería). */
    public function deleteStoredFiles(): void
    {
        $paths = $this->type->isGallery() ? $this->galleryPaths() : [$this->type->isFile() ? $this->value : null];

        foreach ($paths as $path) {
            if (static::isUploadedPath($path)) {
                Storage::disk('public')->delete($path);
            }
        }
    }
}
