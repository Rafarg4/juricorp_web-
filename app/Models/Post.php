<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

#[Fillable(['title', 'slug', 'excerpt', 'body', 'cover', 'video', 'published_at', 'author_id'])]
class Post extends Model
{
    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    /** Solo entradas publicadas (fecha de publicación ya alcanzada). */
    public function scopePublished(Builder $query): void
    {
        $query->whereNotNull('published_at')->where('published_at', '<=', now());
    }

    public function isPublished(): bool
    {
        return $this->published_at !== null && $this->published_at->lte(now());
    }

    public function isScheduled(): bool
    {
        return $this->published_at !== null && $this->published_at->isFuture();
    }

    public function coverUrl(): ?string
    {
        return Content::imageUrl($this->cover);
    }

    /**
     * Contenido en HTML. Se escribe en Markdown simple; el HTML que escriba el usuario se descarta (seguro).
     */
    public function bodyHtml(): HtmlString
    {
        return new HtmlString(Str::markdown((string) $this->body, [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ]));
    }

    /** Resumen: el escrito a mano o el comienzo del contenido. */
    public function summary(int $limit = 160): string
    {
        $text = $this->excerpt ?: strip_tags($this->bodyHtml()->toHtml());

        return Str::limit(trim(preg_replace('/\s+/', ' ', $text)), $limit);
    }

    /** Dirección para insertar el video de YouTube, o null. */
    public function videoEmbedUrl(): ?string
    {
        $id = youtube_id($this->video);

        return $id ? "https://www.youtube-nocookie.com/embed/{$id}" : null;
    }

    public function readingMinutes(): int
    {
        return max(1, (int) ceil(str_word_count(strip_tags((string) $this->body)) / 200));
    }

    public function deleteCover(): void
    {
        if (Content::isUploadedPath($this->cover)) {
            Storage::disk('public')->delete($this->cover);
        }
    }

    /** Genera un slug único a partir del texto dado. */
    public static function uniqueSlug(string $text, ?int $ignoreId = null): string
    {
        $base = Str::slug($text) ?: 'entrada';
        $slug = $base;
        $i = 2;

        while (static::query()->where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $slug = "{$base}-{$i}";
            $i++;
        }

        return $slug;
    }
}
