<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

/** Área de práctica del estudio. Se ve en /{slug} (igual que en la web anterior). */
#[Fillable(['title', 'slug', 'parent_id', 'grupo', 'excerpt', 'body', 'image', 'sort', 'featured', 'active'])]
class Area extends Model
{
    protected function casts(): array
    {
        return [
            'featured' => 'boolean',
            'active' => 'boolean',
            'sort' => 'integer',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('sort')->orderBy('id');
    }

    public function scopeActive(Builder $query): void
    {
        $query->where('active', true);
    }

    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('sort')->orderBy('id');
    }

    public function url(): string
    {
        return route('areas.show', $this);
    }

    public function imageUrl(): ?string
    {
        return Content::imageUrl($this->image);
    }

    /**
     * Áreas agrupadas por su «grupo», en el orden en que aparece cada grupo.
     * Las que no tienen grupo quedan juntas bajo la clave "".
     *
     * @return \Illuminate\Support\Collection<string, Collection<int, Area>>
     */
    public static function agrupar(Collection $areas): \Illuminate\Support\Collection
    {
        return $areas->groupBy(fn (Area $a) => trim((string) $a->grupo));
    }

    /** Texto en Markdown simple; el HTML que escriba el usuario se descarta. */
    public function bodyHtml(): HtmlString
    {
        return markdown($this->body);
    }

    public function summary(int $limit = 160): string
    {
        $text = $this->excerpt ?: strip_tags($this->bodyHtml()->toHtml());

        return Str::limit(trim(preg_replace('/\s+/', ' ', $text)), $limit);
    }

    public function deleteImage(): void
    {
        if (Content::isUploadedPath($this->image)) {
            Storage::disk('public')->delete($this->image);
        }
    }

    /** Direcciones que ya usa el sitio: un área no puede llamarse así. */
    public const RESERVED_SLUGS = ['admin', 'blog', 'nosotros', 'contacto', 'suscripcion', 'up', 'uploads', 'img', 'css', 'js',
        'servicios-juridicos', 'medicos-y-odontologos', 'sitemap', 'storage', 'login', 'articulos', 'residencia-legal-y-fiscal'];

    public static function uniqueSlug(string $text, ?int $ignoreId = null): string
    {
        $base = Str::slug($text) ?: 'area';
        if (in_array($base, self::RESERVED_SLUGS, true)) {
            $base .= '-area';
        }
        $slug = $base;
        $i = 2;

        while (static::query()->where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $slug = "{$base}-{$i}";
            $i++;
        }

        return $slug;
    }
}
