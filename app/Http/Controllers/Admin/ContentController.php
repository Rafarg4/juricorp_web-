<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Content;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Edición de valores (textos, imágenes, galerías, videos y PDF). Disponible para admin y desarrollador.
 */
class ContentController extends Controller
{
    public function index(): View
    {
        $sections = Content::query()->orderBy('sort')->orderBy('id')->get()->groupBy('section');

        return view('admin.contents.index', compact('sections'));
    }

    public function edit(string $section): View
    {
        $fields = $this->fieldsOf($section);

        return view('admin.contents.edit', compact('section', 'fields'));
    }

    public function update(Request $request, string $section): RedirectResponse
    {
        $fields = $this->fieldsOf($section);

        $rules = [];
        $attributes = [];
        foreach ($fields as $field) {
            if ($field->type->isGallery()) {
                $rules["fields.{$field->id}"] = ['nullable', 'array', 'max:30'];
                $rules["fields.{$field->id}.*"] = $field->type->rules();
                $rules["remove_gallery.{$field->id}"] = ['nullable', 'array'];
                $attributes["fields.{$field->id}.*"] = $field->label;
            } else {
                $rules["fields.{$field->id}"] = $field->type->rules();
                $rules["remove.{$field->id}"] = ['nullable', 'boolean'];
            }
            $attributes["fields.{$field->id}"] = $field->label;
        }

        $request->validate($rules, [], $attributes);

        foreach ($fields as $field) {
            match (true) {
                $field->type->isGallery() => $this->updateGallery($request, $field),
                $field->type->isFile() => $this->updateFile($request, $field),
                default => $field->fill(['value' => $request->input("fields.{$field->id}")])->save(),
            };
        }

        return redirect()
            ->route('admin.contents.edit', $section)
            ->with('status', 'Cambios guardados correctamente.');
    }

    private function updateFile(Request $request, Content $field): void
    {
        $file = $request->file("fields.{$field->id}");

        if ($file) {
            $field->deleteStoredFiles();
            $field->value = $file->store('contents', 'public');
            $field->save();
        } elseif ($request->boolean("remove.{$field->id}")) {
            $field->deleteStoredFiles();
            $field->value = null;
            $field->save();
        }
    }

    private function updateGallery(Request $request, Content $field): void
    {
        $remove = (array) $request->input("remove_gallery.{$field->id}", []);
        $files = (array) $request->file("fields.{$field->id}", []);

        if (! $remove && ! $files) {
            return;
        }

        if ($remove) {
            $field->removeFromGallery($remove);
        }
        if ($files) {
            $field->addToGallery(...$files);
        }
        $field->save();
    }

    /**
     * @return Collection<int, Content>
     */
    private function fieldsOf(string $section): Collection
    {
        $fields = Content::query()->where('section', $section)->orderBy('sort')->orderBy('id')->get();

        abort_if($fields->isEmpty(), 404);

        return $fields;
    }
}
