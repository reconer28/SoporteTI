<?php
namespace App\Http\Controllers;
use App\Models\SupportTicket;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class AdminTicketController extends Controller
{
    public function index(Request $request)
    {
        $data = $request->validate(['status' => ['nullable', Rule::in(SupportTicket::STATUSES)]]);
        $status = $data['status'] ?? null;
        $tickets = SupportTicket::with('user')->when($status, fn ($query) => $query->where('status', $status))
            ->latest()->paginate(10)->withQueryString();
        // Los contadores muestran el total general, aunque haya un filtro activo.
        $counts = SupportTicket::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
        return view('admin.tickets', compact('tickets', 'counts', 'status'));
    }
    public function show(SupportTicket $ticket)
    {
        $ticket->load('user');
        return view('admin.show', compact('ticket'));
    }
    public function updateStatus(Request $request, SupportTicket $ticket)
    {
        $data = $request->validate(['status' => ['required', Rule::in(SupportTicket::STATUSES)]]);
        $ticket->update($data);
        return back()->with('success', 'Estado actualizado.');
    }
}
