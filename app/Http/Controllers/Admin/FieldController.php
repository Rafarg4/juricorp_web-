<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContentType;
use App\Http\Controllers\Controller;
use App\Models\Content;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Definición de campos editables (estructura). Solo desarrollador.
 */
class FieldController extends Controller
{
    public function index(): View
    {
        $fields = Content::query()->orderBy('sort')->orderBy('id')->get()->groupBy('section');

        return view('admin.fields.index', compact('fields'));
    }

    public function create(Request $request): View
    {
        return view('admin.fields.form', [
            'field' => new Content([
                'section' => $request->query('section'),
                'type' => ContentType::Text,
                'sort' => (int) Content::query()->max('sort') + 10,
            ]),
            'sections' => $this->sections(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Content::create($this->validated($request));

        return redirect()->route('admin.fields.index')->with('status', 'Campo creado.');
    }

    public function edit(Content $content): View
    {
        return view('admin.fields.form', [
            'field' => $content,
            'sections' => $this->sections(),
        ]);
    }

    public function update(Request $request, Content $content): RedirectResponse
    {
        $data = $this->validated($request, $content);

        // Si cambia de tipo, borramos los archivos subidos y el valor (ya no tendría sentido).
        if ($data['type'] !== $content->type->value && ($content->type->isFile() || $content->type->isGallery())) {
            $content->deleteStoredFiles();
            $data['value'] = null;
        }

        $content->update($data);

        return redirect()->route('admin.fields.index')->with('status', 'Campo actualizado.');
    }

    public function destroy(Content $content): RedirectResponse
    {
        $content->deleteStoredFiles();
        $content->delete();

        return redirect()->route('admin.fields.index')->with('status', 'Campo eliminado.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?Content $content = null): array
    {
        $data = $request->validate([
            'section' => ['required', 'string', 'max:60', 'regex:/^[a-z0-9_-]+$/'],
            'key' => ['required', 'string', 'max:120', 'regex:/^[a-z0-9_.-]+$/', Rule::unique('contents', 'key')->ignore($content)],
            'label' => ['required', 'string', 'max:255'],
            'type' => ['required', Rule::enum(ContentType::class)],
            'help' => ['nullable', 'string', 'max:255'],
            'sort' => ['nullable', 'integer', 'min:0'],
        ], [
            'section.regex' => 'La sección solo puede tener minúsculas, números, guiones y guion bajo.',
            'key.regex' => 'La clave solo puede tener minúsculas, números, puntos, guiones y guion bajo.',
        ]);

        $data['sort'] ??= 0;

        return $data;
    }

    /**
     * @return \Illuminate\Support\Collection<int, string>
     */
    private function sections()
    {
        return Content::query()->distinct()->orderBy('section')->pluck('section');
    }
}
