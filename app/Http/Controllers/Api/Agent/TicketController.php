<?php

namespace App\Http\Controllers\Api\Agent;

use App\Http\Controllers\Controller;
use App\Models\SupportTicket;
use App\Models\SupportTicketMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TicketController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $agent = $request->user();

        $tickets = SupportTicket::where('agent_id', $agent->id)
            ->with('latestMessage')
            ->orderByDesc('updated_at')
            ->get()
            ->map(fn (SupportTicket $ticket) => $this->formatTicketSummary($ticket));

        return response()->json(['success' => true, 'data' => $tickets]);
    }

    public function store(Request $request): JsonResponse
    {
        $agent = $request->user();

        $data = $request->validate([
            'subject' => 'required|string|max:200',
            'message' => 'required|string|max:5000',
        ]);

        $ticket = DB::transaction(function () use ($agent, $data) {
            $ticket = SupportTicket::create([
                'agent_id' => $agent->id,
                'subject'  => $data['subject'],
                'status'   => SupportTicket::STATUS_OPEN,
            ]);

            SupportTicketMessage::create([
                'support_ticket_id' => $ticket->id,
                'body'              => $data['message'],
                'sender_type'       => SupportTicketMessage::SENDER_AGENT,
                'agent_id'          => $agent->id,
            ]);

            return $ticket;
        });

        $ticket->load(['messages.agent', 'messages.user']);

        return response()->json([
            'success' => true,
            'message' => 'Support ticket created.',
            'data'    => $this->formatTicketDetail($ticket),
        ], 201);
    }

    public function show(Request $request, SupportTicket $ticket): JsonResponse
    {
        $agent = $request->user();

        if (! $ticket->belongsToAgent($agent)) {
            return response()->json([
                'success' => false,
                'message' => 'Ticket not found. This ticket does not belong to your account.',
                'errors'  => [
                    'ticket_id'              => (int) $ticket->id,
                    'ticket_agent_id'        => (int) $ticket->agent_id,
                    'authenticated_agent_id' => (int) $agent->id,
                    'reason'                 => 'not_assigned',
                ],
            ], 404);
        }

        $ticket->load(['messages.agent', 'messages.user']);

        return response()->json([
            'success' => true,
            'data'    => $this->formatTicketDetail($ticket),
        ]);
    }

    public function reply(Request $request, SupportTicket $ticket): JsonResponse
    {
        $agent = $request->user();

        if (! $ticket->belongsToAgent($agent)) {
            return response()->json([
                'success' => false,
                'message' => 'Ticket not found. This ticket does not belong to your account.',
                'errors'  => [
                    'ticket_id'              => (int) $ticket->id,
                    'ticket_agent_id'        => (int) $ticket->agent_id,
                    'authenticated_agent_id' => (int) $agent->id,
                    'reason'                 => 'not_assigned',
                ],
            ], 404);
        }

        if ($ticket->isClosed()) {
            return response()->json([
                'success' => false,
                'message' => 'This ticket is closed. You cannot reply.',
            ], 422);
        }

        $data = $request->validate([
            'message' => 'required|string|max:5000',
        ]);

        $message = SupportTicketMessage::create([
            'support_ticket_id' => $ticket->id,
            'body'              => $data['message'],
            'sender_type'       => SupportTicketMessage::SENDER_AGENT,
            'agent_id'          => $agent->id,
        ]);

        $ticket->touch();
        $ticket->load(['messages.agent', 'messages.user']);

        return response()->json([
            'success' => true,
            'message' => 'Reply sent.',
            'data'    => [
                'ticket'  => $this->formatTicketDetail($ticket),
                'message' => $this->formatMessage($message->load(['agent', 'user'])),
            ],
        ]);
    }

    private function formatTicketSummary(SupportTicket $ticket): array
    {
        $latest = $ticket->latestMessage;

        return [
            'id'              => $ticket->id,
            'subject'         => $ticket->subject,
            'status'          => $ticket->status,
            'closed_at'       => $ticket->closed_at?->toIso8601String(),
            'created_at'      => $ticket->created_at->toIso8601String(),
            'updated_at'      => $ticket->updated_at->toIso8601String(),
            'latest_message'  => $latest ? [
                'body'        => mb_strimwidth($latest->body, 0, 120, '…'),
                'sender_type' => $latest->sender_type,
                'created_at'  => $latest->created_at->toIso8601String(),
            ] : null,
        ];
    }

    private function formatTicketDetail(SupportTicket $ticket): array
    {
        return [
            'id'         => $ticket->id,
            'subject'    => $ticket->subject,
            'status'     => $ticket->status,
            'closed_at'  => $ticket->closed_at?->toIso8601String(),
            'created_at' => $ticket->created_at->toIso8601String(),
            'updated_at' => $ticket->updated_at->toIso8601String(),
            'messages'   => $ticket->messages->map(fn ($m) => $this->formatMessage($m))->values()->all(),
        ];
    }

    private function formatMessage(SupportTicketMessage $message): array
    {
        return [
            'id'          => $message->id,
            'body'        => $message->body,
            'sender_type' => $message->sender_type,
            'sender_name' => $message->senderName(),
            'created_at'  => $message->created_at->toIso8601String(),
        ];
    }
}
