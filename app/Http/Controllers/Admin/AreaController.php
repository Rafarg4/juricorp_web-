<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Area;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * Áreas de práctica (Derecho Civil, Penal, ...). Disponible para admin y desarrollador.
 */
class AreaController extends Controller
{
    public function index(): View
    {
        // Las principales y debajo de cada una sus subáreas.
        $areas = Area::query()->whereNull('parent_id')->with(['children'])->ordered()->get();

        return view('admin.areas.index', compact('areas'));
    }

    public function create(): View
    {
        return view('admin.areas.form', [
            'area' => new Area(['active' => true, 'featured' => true, 'sort' => (int) Area::max('sort') + 1]),
            'parents' => $this->parents(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $area = new Area;
        $this->save($request, $area);

        return redirect()->route('admin.areas.edit', $area)->with('status', 'Área creada.');
    }

    public function edit(Area $area): View
    {
        return view('admin.areas.form', ['area' => $area, 'parents' => $this->parents($area)]);
    }

    public function update(Request $request, Area $area): RedirectResponse
    {
        $this->save($request, $area);

        return redirect()->route('admin.areas.edit', $area)->with('status', 'Cambios guardados.');
    }

    public function destroy(Area $area): RedirectResponse
    {
        $area->deleteImage();
        $area->delete(); // sus subáreas quedan como áreas principales

        return redirect()->route('admin.areas.index')->with('status', 'Área eliminada.');
    }

    private function parents(?Area $except = null)
    {
        return Area::query()->whereNull('parent_id')->when($except, fn ($q) => $q->whereKeyNot($except->id))->ordered()->get(['id', 'title']);
    }

    private function save(Request $request, Area $area): void
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:200', 'regex:/^[a-z0-9-]+$/', Rule::notIn(Area::RESERVED_SLUGS), Rule::unique('areas', 'slug')->ignore($area)],
            'grupo' => ['nullable', 'string', 'max:80'],
            'parent_id' => ['nullable', 'integer', Rule::exists('areas', 'id')->whereNull('parent_id'), Rule::notIn(array_filter([$area->id]))],
            'excerpt' => ['nullable', 'string', 'max:300'],
            'body' => ['nullable', 'string', 'max:100000'],
            'image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'remove_image' => ['nullable', 'boolean'],
            'sort' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'featured' => ['nullable', 'boolean'],
            'active' => ['nullable', 'boolean'],
        ], [
            'slug.regex' => 'La dirección solo puede tener minúsculas, números y guiones.',
            'slug.not_in' => 'Esa dirección la usa el sitio: elige otra.',
            'slug.unique' => 'Ya hay otra área con esa dirección.',
            'parent_id.exists' => 'Solo se puede poner dentro de un área principal.',
            'parent_id.not_in' => 'Un área no puede estar dentro de sí misma.',
        ], [
            'title' => 'título', 'grupo' => 'grupo', 'slug' => 'dirección', 'parent_id' => 'área principal', 'excerpt' => 'resumen', 'body' => 'contenido', 'image' => 'imagen',
        ]);

        if (! empty($data['parent_id']) && $area->exists && $area->children()->exists()) {
            throw ValidationException::withMessages(['parent_id' => 'Esta área tiene subáreas: no puede estar dentro de otra.']);
        }

        $area->fill([
            'title' => $data['title'],
            'slug' => Area::uniqueSlug(($data['slug'] ?? null) ?: $data['title'], $area->id),
            'parent_id' => $data['parent_id'] ?? null,
            // Las subáreas siguen a su principal: el grupo solo tiene sentido en las principales.
            'grupo' => empty($data['parent_id']) ? (trim((string) ($data['grupo'] ?? '')) ?: null) : null,
            'excerpt' => $data['excerpt'] ?? null,
            'body' => $data['body'] ?? null,
            'sort' => (int) ($data['sort'] ?? 0),
            'featured' => $request->boolean('featured'),
            'active' => $request->boolean('active'),
        ]);

        if ($request->file('image')) {
            $area->deleteImage();
            $area->image = $request->file('image')->store('areas', 'public');
        } elseif ($request->boolean('remove_image')) {
            $area->deleteImage();
            $area->image = null;
        }

        $area->save();
    }
}
