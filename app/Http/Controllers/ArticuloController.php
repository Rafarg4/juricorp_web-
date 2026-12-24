<?php

namespace App\Http\Controllers;

use App\Services\PanelArticulos;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * Artículos jurídicos del sistema JuriCorp, mostrados con el diseño del sitio.
 * Se cargan y editan en el sistema; aquí solo se leen y se reciben comentarios.
 */
class ArticuloController extends Controller
{
    public function __construct(private readonly PanelArticulos $panel) {}

    public function index(): View
    {
        $articulos = $this->panel->todos();

        return view('site.articulos.index', [
            'articulos' => $articulos ?? collect(),
            'sinConexion' => $articulos === null,
        ]);
    }

    public function show(int $id, ?string $slug = null): View|RedirectResponse
    {
        $datos = $this->panel->buscar($id);
        abort_if($datos === null, 404);

        $articulo = $datos['articulo'];

        // Una sola dirección por artículo: /articulos/{id}/{titulo}
        if ($slug !== $articulo->slug()) {
            return redirect()->to($articulo->url(), 301);
        }

        $otros = ($this->panel->todos() ?? collect())
            ->reject(fn ($a) => $a->id === $articulo->id)
            ->take(3);

        return view('site.articulos.show', [
            'articulo' => $articulo,
            'comentarios' => $datos['comentarios'],
            'otros' => $otros,
        ]);
    }

    public function comentar(Request $request, int $id): RedirectResponse
    {
        // Vuelve a la página del artículo desde donde se envió (sin pasar por la redirección
        // de la dirección corta, que haría perder el aviso de "gracias").
        $previa = strtok(url()->previous(), '#');
        $destino = (parse_url($previa, PHP_URL_HOST) === $request->getHost()
            && preg_match('#^/articulos/'.$id.'(/|$)#', (string) parse_url($previa, PHP_URL_PATH)))
            ? $previa
            : route('articulos.show', ['id' => $id]);
        $volver = fn () => redirect()->to($destino.'#comentarios');

        // Campo trampa para bots (igual que en el formulario de contacto).
        if (filled($request->input('zx_confirmacion'))) {
            Log::info('Comentario de artículo descartado por el filtro anti-bots.', ['ip' => $request->ip()]);

            return $volver()->with('comentario_ok', true);
        }

        $datos = $request->validateWithBag('comentario', [
            'autor' => ['required', 'string', 'max:120'],
            'comentario' => ['required', 'string', 'min:3', 'max:5000'],
            'calificacion' => ['required', 'integer', 'between:1,5'],
        ], [
            'calificacion.required' => 'Elija una calificación de 1 a 5 estrellas.',
        ], [
            'autor' => 'nombre',
            'comentario' => 'comentario',
            'calificacion' => 'calificación',
        ]);

        $resultado = $this->panel->comentar($id, trim($datos['autor']), trim($datos['comentario']), (int) $datos['calificacion']);

        if ($resultado['ok']) {
            return $volver()->with('comentario_ok', true);
        }

        abort_if($resultado['status'] === 404, 404);

        if ($resultado['status'] === 422 && $resultado['errors']) {
            $errores = collect($resultado['errors'])
                ->only(['autor', 'comentario', 'calificacion'])
                ->map(fn ($m) => (array) $m)
                ->all();

            throw ValidationException::withMessages($errores ?: ['comentario' => [$resultado['message'] ?? 'Revise los datos.']])
                ->errorBag('comentario')
                ->redirectTo($destino.'#comentarios');
        }

        return $volver()->withInput()->with('comentario_error', 'No se pudo enviar el comentario. Intente de nuevo en unos minutos.');
    }
}
