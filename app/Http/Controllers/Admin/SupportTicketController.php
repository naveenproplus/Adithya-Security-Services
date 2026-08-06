<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agent;
use App\Models\SupportTicket;
use App\Models\SupportTicketMessage;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class SupportTicketController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('View Support Tickets');

        if ($request->ajax()) {
            $query = SupportTicket::with(['agent', 'latestMessage'])
                ->when($request->filled('filter_status'), fn ($q) => $q->where('status', $request->filter_status))
                ->when($request->filled('filter_agent_id'), fn ($q) => $q->where('agent_id', $request->filter_agent_id))
                ->orderByDesc('updated_at');

            return app(DataTables::class)->eloquent($query)
                ->addIndexColumn()
                ->addColumn('agent_name', fn (SupportTicket $t) => $t->agent?->name ?? '—')
                ->addColumn('status_badge', function (SupportTicket $t) {
                    return $t->isClosed()
                        ? '<span class="badge bg-secondary-transparent">Closed</span>'
                        : '<span class="badge bg-success-transparent">Open</span>';
                })
                ->addColumn('latest_preview', function (SupportTicket $t) {
                    $msg = $t->latestMessage;
                    if (! $msg) {
                        return '—';
                    }

                    return e(mb_strimwidth($msg->body, 0, 80, '…'));
                })
                ->addColumn('last_activity', fn (SupportTicket $t) => $t->updated_at?->format('d M Y H:i') ?? '—')
                ->addColumn('actions', function (SupportTicket $t) {
                    return '<a href="'.route('admin.support-tickets.show', $t->id).'" class="btn btn-info-light btn-sm btn-icon btn-wave" title="View"><i class="ri-eye-line"></i></a>';
                })
                ->rawColumns(['status_badge', 'actions'])
                ->make(true);
        }

        $agents = Agent::where('is_active', true)->orderBy('name')->get();

        return view('admin.support-tickets.index', compact('agents'));
    }

    public function show(SupportTicket $supportTicket)
    {
        $this->authorize('View Support Tickets');

        $supportTicket->load(['agent', 'closedBy', 'messages.agent', 'messages.user']);

        return view('admin.support-tickets.show', ['ticket' => $supportTicket]);
    }

    public function reply(Request $request, SupportTicket $supportTicket)
    {
        $this->authorize('Reply Support Tickets');

        if ($supportTicket->isClosed()) {
            return back()->with('error', 'This ticket is closed. You cannot reply.');
        }

        $data = $request->validate([
            'message' => 'required|string|max:5000',
        ]);

        SupportTicketMessage::create([
            'support_ticket_id' => $supportTicket->id,
            'body'              => $data['message'],
            'sender_type'       => SupportTicketMessage::SENDER_ADMIN,
            'user_id'           => auth()->id(),
        ]);

        $supportTicket->touch();

        return back()->with('success', 'Reply sent.');
    }

    public function close(SupportTicket $supportTicket)
    {
        $this->authorize('Close Support Tickets');

        if ($supportTicket->isClosed()) {
            return back()->with('error', 'Ticket is already closed.');
        }

        $supportTicket->update([
            'status'    => SupportTicket::STATUS_CLOSED,
            'closed_at' => now(),
            'closed_by' => auth()->id(),
        ]);

        return back()->with('success', 'Ticket closed.');
    }
}
