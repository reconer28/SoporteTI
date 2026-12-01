<?php

namespace App\Http\Controllers;

use App\Models\SupportTicket;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminTicketController extends Controller
{
    public function index(Request $peticion)
    {
        $estado = $this->validarFiltro($peticion);
        $solicitudes = $this->consultarSolicitudes($estado);
        $totales = $this->contarEstados();

        if ($peticion->expectsJson()) {
            return response()->json(['data' => $solicitudes, 'counts' => $totales]);
        }

        return view('admin.tickets', compact('solicitudes', 'totales', 'estado'));
    }

    public function datos(Request $peticion)
    {
        $estado = $this->validarFiltro($peticion);

        return response()->json([
            'data' => $this->consultarSolicitudes($estado),
            'counts' => $this->contarEstados(),
        ]);
    }

    public function show(Request $peticion, SupportTicket $solicitud)
    {
        $solicitud->load('user:id,name,email');

        if ($peticion->expectsJson()) {
            return response()->json(['ticket' => $solicitud]);
        }

        return view('admin.show', compact('solicitud'));
    }

    public function actualizarEstado(Request $peticion, SupportTicket $solicitud)
    {
        $datos = $peticion->validate([
            'status' => ['required', Rule::in(SupportTicket::STATUSES)],
        ]);
        $solicitud->update($datos);

        if ($peticion->expectsJson()) {
            return response()->json([
                'message' => 'Estado actualizado correctamente.',
                'ticket' => $solicitud,
            ]);
        }

        return back()->with('success', 'Estado actualizado correctamente.');
    }

    private function validarFiltro(Request $peticion): ?string
    {
        $datos = $peticion->validate([
            'status' => ['nullable', Rule::in(SupportTicket::STATUSES)],
        ]);

        return $datos['status'] ?? null;
    }

    private function consultarSolicitudes(?string $estado)
    {
        return SupportTicket::with('user:id,name,email')
            ->when($estado, fn ($consulta) => $consulta->where('status', $estado))
            ->latest()
            ->get();
    }

    private function contarEstados(): array
    {
        // Los contadores muestran todos los casos, aunque la tabla esté filtrada.
        $cantidades = SupportTicket::selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');
        $totales = [];

        foreach (SupportTicket::STATUSES as $estado) {
            $totales[$estado] = (int) ($cantidades[$estado] ?? 0);
        }

        return $totales;
    }
}
