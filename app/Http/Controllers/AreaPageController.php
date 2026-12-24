<?php

namespace App\Http\Controllers;

use App\Models\Area;
use Illuminate\View\View;

/** Página pública de un área de práctica. */
class AreaPageController extends Controller
{
    public function show(Area $area): View
    {
        // Las áreas ocultas solo las ven los usuarios del panel (vista previa).
        abort_unless($area->active || auth()->check(), 404);

        $area->load(['parent', 'children' => fn ($q) => $q->active()]);

        return view('site.area', [
            'area' => $area,
            'others' => Area::query()->active()->whereNull('parent_id')->whereKeyNot($area->id)->ordered()->get(),
        ]);
    }
}
