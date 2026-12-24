<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Residencia legal y fiscal en Paraguay (antes en sistema.juricorpvillanueva.com/residencial_legal_fisica).
 * Los textos se editan en el panel (sección «residencia»). Las solicitudes de diagnóstico llegan a
 * Mensajes del panel, con el asunto «Residencia: …».
 */
class ResidenciaController extends Controller
{
    public function show(): View
    {
        $servicios = collect(content_lines('residencia.servicios'))->map(function (string $linea) {
            [$titulo, $texto] = array_pad(array_map('trim', explode('|', $linea, 2)), 2, '');

            return (object) compact('titulo', 'texto');
        });

        return view('site.residencia', [
            'servicios' => $servicios,
            'pasos' => content_lines('residencia.pasos'),
            'razones' => content_lines('residencia.razones'),
            'motivos' => $this->motivos(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $volver = fn () => redirect()->to(route('residencia').'#diagnostico');

        // Campo trampa para bots (igual que en el formulario de contacto).
        if (filled($request->input('zx_confirmacion'))) {
            Log::info('Solicitud de residencia descartada por el filtro anti-bots.', ['ip' => $request->ip()]);

            return $volver()->with('residencia_ok', true);
        }

        $datos = $request->validateWithBag('residencia', [
            'nombre' => ['required', 'string', 'max:120'],
            'pais' => ['required', 'string', 'max:80'],
            'email' => ['required', 'email', 'max:255'],
            'telefono' => ['required', 'string', 'max:50'],
            'motivo' => ['required', 'string', Rule::in($this->motivos())],
            'mensaje' => ['nullable', 'string', 'max:5000'],
            'consentimiento' => ['accepted'],
        ], [
            'consentimiento.accepted' => 'Debe aceptar el tratamiento de sus datos para enviar la solicitud.',
            'motivo.in' => 'Elija un motivo de la lista.',
        ], [
            'nombre' => 'nombre completo',
            'pais' => 'país de origen',
            'email' => 'email',
            'telefono' => 'teléfono / WhatsApp',
            'motivo' => 'motivo del contacto',
            'mensaje' => 'mensaje',
        ]);

        ContactMessage::create([
            'name' => $datos['nombre'],
            'email' => mb_strtolower($datos['email']),
            'phone' => $datos['telefono'],
            'subject' => mb_substr('Residencia: '.$datos['motivo'], 0, 160),
            'message' => trim("País de origen: {$datos['pais']}\n\n".($datos['mensaje'] ?? '')),
            'ip' => $request->ip(),
        ]);

        return $volver()->with('residencia_ok', true);
    }

    /** @return array<int, string> */
    private function motivos(): array
    {
        return content_lines('residencia.motivos') ?: ['Residencia / Cédula', 'RUC / Fiscalidad', 'Empresa / Inversión', 'Otro'];
    }
}
