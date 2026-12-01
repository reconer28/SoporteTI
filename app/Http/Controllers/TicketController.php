<?php

namespace App\Http\Controllers;

use App\Models\SupportTicket;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TicketController extends Controller
{
    public function index(Request $peticion)
    {
        $solicitudes = $peticion->user()->tickets()->latest()->get();

        if ($peticion->expectsJson()) {
            return response()->json(['data' => $solicitudes]);
        }

        return view('tickets.index', compact('solicitudes'));
    }

    public function create()
    {
        return view('tickets.create');
    }

    public function store(Request $peticion)
    {
        $datos = $this->validarDatos($peticion);
        $datos['status'] = 'pendiente';
        $solicitud = $peticion->user()->tickets()->create($datos);

        if ($peticion->expectsJson()) {
            return response()->json([
                'message' => 'Solicitud registrada correctamente.',
                'ticket' => $solicitud,
            ], 201);
        }

        return redirect()->route('tickets.show', $solicitud)
            ->with('success', 'Solicitud registrada correctamente.');
    }

    public function show(Request $peticion, SupportTicket $solicitud)
    {
        $this->verificarPropietario($peticion, $solicitud);

        if ($peticion->expectsJson()) {
            return response()->json(['ticket' => $solicitud]);
        }

        return view('tickets.show', compact('solicitud'));
    }

    public function edit(Request $peticion, SupportTicket $solicitud)
    {
        $this->verificarPropietario($peticion, $solicitud);

        return view('tickets.edit', compact('solicitud'));
    }

    public function update(Request $peticion, SupportTicket $solicitud)
    {
        $this->verificarPropietario($peticion, $solicitud);
        // El estado queda fuera de los campos editables por el propietario.
        $solicitud->update($this->validarDatos($peticion));

        if ($peticion->expectsJson()) {
            return response()->json([
                'message' => 'Solicitud actualizada correctamente.',
                'ticket' => $solicitud,
            ]);
        }

        return redirect()->route('tickets.show', $solicitud)
            ->with('success', 'Solicitud actualizada correctamente.');
    }

    public function destroy(Request $peticion, SupportTicket $solicitud)
    {
        $this->verificarPropietario($peticion, $solicitud);
        $solicitud->delete();

        if ($peticion->expectsJson()) {
            return response()->json(['message' => 'Solicitud eliminada correctamente.']);
        }

        return redirect()->route('tickets.index')->with('success', 'Solicitud eliminada correctamente.');
    }

    private function verificarPropietario(Request $peticion, SupportTicket $solicitud): void
    {
        abort_unless($solicitud->user_id === $peticion->user()->id, 403);
    }

    private function validarDatos(Request $peticion): array
    {
        return $peticion->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:10000'],
            'category' => ['required', Rule::in(SupportTicket::CATEGORIES)],
            'priority' => ['required', Rule::in(SupportTicket::PRIORITIES)],
        ]);
    }
}
