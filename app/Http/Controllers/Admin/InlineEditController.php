<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Content;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Guarda contenidos editados directamente sobre la página (modo edición).
 * Disponible para admin y desarrollador.
 */
class InlineEditController extends Controller
{
    public function update(Request $request, string $key): JsonResponse
    {
        $content = $this->find($key);
        abort_if($content->type->isGallery(), 422, 'Usa las acciones de galería.');

        if ($content->type->isFile()) {
            $request->validate(['file' => ['required', ...array_diff($content->type->rules(), ['nullable'])]], [], ['file' => $content->label]);

            $content->deleteStoredFiles();
            $content->value = $request->file('file')->store('contents', 'public');
        } else {
            $data = $request->validate(['value' => $content->type->rules()], [], ['value' => $content->label]);
            $value = isset($data['value']) ? trim($data['value']) : null;
            $content->value = $value === '' ? null : $value;
        }

        $content->save();

        return $this->respond($content);
    }

    public function galleryAdd(Request $request, string $key): JsonResponse
    {
        $content = $this->find($key);
        abort_unless($content->type->isGallery(), 404);

        $request->validate([
            'files' => ['required', 'array', 'max:20'],
            'files.*' => array_diff($content->type->rules(), ['nullable']),
        ], [], ['files.*' => 'imagen', 'files' => 'imágenes']);

        $content->addToGallery(...$request->file('files'));
        $content->save();

        return $this->respond($content);
    }

    public function galleryRemove(Request $request, string $key): JsonResponse
    {
        $content = $this->find($key);
        abort_unless($content->type->isGallery(), 404);

        $data = $request->validate(['path' => ['required', 'string']]);
        $content->removeFromGallery([$data['path']]);
        $content->save();

        return $this->respond($content);
    }

    private function find(string $key): Content
    {
        return Content::query()->where('key', $key)->firstOrFail();
    }

    private function respond(Content $content): JsonResponse
    {
        return response()->json([
            'key' => $content->key,
            'value' => $content->value,
            'url' => $content->type->isFile() ? Content::imageUrl($content->value) : null,
            'gallery' => $content->type->isGallery()
                ? array_map(fn ($p) => ['path' => $p, 'url' => Content::imageUrl($p)], $content->galleryPaths())
                : null,
            'message' => 'Guardado',
        ]);
    }
}
