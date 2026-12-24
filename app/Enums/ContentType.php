<?php

namespace App\Enums;

enum ContentType: string
{
    case Text = 'text';
    case Textarea = 'textarea';
    case Image = 'image';
    case Gallery = 'gallery';
    case Video = 'video';
    case File = 'file';
    case Url = 'url';
    case Email = 'email';
    case Color = 'color';

    public function label(): string
    {
        return match ($this) {
            self::Text => 'Texto corto',
            self::Textarea => 'Texto largo',
            self::Image => 'Imagen',
            self::Gallery => 'Galería de imágenes',
            self::Video => 'Video',
            self::File => 'Archivo PDF',
            self::Url => 'Enlace',
            self::Email => 'Email',
            self::Color => 'Color',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Text => 'type',
            self::Textarea => 'align-left',
            self::Image => 'image',
            self::Gallery => 'layers',
            self::Video => 'video',
            self::File => 'file-text',
            self::Url => 'link',
            self::Email => 'mail',
            self::Color => 'palette',
        };
    }

    /** ¿Es un único archivo que se sube (imagen, video o PDF)? */
    public function isFile(): bool
    {
        return in_array($this, [self::Image, self::Video, self::File], true);
    }

    public function isGallery(): bool
    {
        return $this === self::Gallery;
    }

    /** Tipos MIME aceptados en el selector de archivos. */
    public function accept(): ?string
    {
        return match ($this) {
            self::Image, self::Gallery => 'image/jpeg,image/png,image/webp,image/gif',
            self::Video => 'video/mp4,video/webm',
            self::File => 'application/pdf',
            default => null,
        };
    }

    /**
     * Reglas de validación para el valor de un campo de este tipo.
     * En las galerías son las reglas de CADA imagen.
     *
     * @return array<int, string>
     */
    public function rules(): array
    {
        return match ($this) {
            self::Text => ['nullable', 'string', 'max:255'],
            self::Textarea => ['nullable', 'string', 'max:10000'],
            self::Image, self::Gallery => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,gif', 'max:5120'],
            self::Video => ['nullable', 'file', 'mimetypes:video/mp4,video/webm', 'max:102400'],
            self::File => ['nullable', 'file', 'mimes:pdf', 'max:20480'],
            self::Url => ['nullable', 'string', 'max:2048'],
            self::Email => ['nullable', 'email', 'max:255'],
            self::Color => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
        };
    }
}
