<?php
namespace App\Http\Controllers;
use App\Models\SupportTicket;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class TicketController extends Controller
{
    public function index(Request $request)
    {
        $tickets = $request->user()->tickets()->latest()->paginate(10);
        return view('tickets.index', compact('tickets'));
    }
    public function create() { return view('tickets.create'); }
    public function store(Request $request)
    {
        $ticket = $request->user()->tickets()->create($this->validated($request));
        return redirect()->route('tickets.show', $ticket)->with('success', 'Solicitud registrada.');
    }
    public function show(Request $request, SupportTicket $ticket)
    {
        $this->checkOwner($request, $ticket);
        return view('tickets.show', compact('ticket'));
    }
    public function edit(Request $request, SupportTicket $ticket)
    {
        $this->checkOwner($request, $ticket);
        return view('tickets.edit', compact('ticket'));
    }
    public function update(Request $request, SupportTicket $ticket)
    {
        $this->checkOwner($request, $ticket);
        $ticket->update($this->validated($request));
        return redirect()->route('tickets.show', $ticket)->with('success', 'Solicitud actualizada.');
    }
    public function destroy(Request $request, SupportTicket $ticket)
    {
        $this->checkOwner($request, $ticket);
        $ticket->delete();
        return redirect()->route('tickets.index')->with('success', 'Solicitud eliminada.');
    }
    private function checkOwner(Request $request, SupportTicket $ticket): void
    {
        abort_unless($ticket->user_id === $request->user()->id, 403);
    }
    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:10000'],
            'category' => ['required', Rule::in(SupportTicket::CATEGORIES)],
            'priority' => ['required', Rule::in(SupportTicket::PRIORITIES)],
            'status' => ['required', Rule::in(SupportTicket::STATUSES)],
        ]);
    }
}
