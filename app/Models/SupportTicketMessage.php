<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupportTicketMessage extends Model
{
    public const SENDER_AGENT = 'agent';
    public const SENDER_ADMIN = 'admin';

    protected $fillable = [
        'support_ticket_id',
        'body',
        'sender_type',
        'agent_id',
        'user_id',
    ];

    public function ticket()
    {
        return $this->belongsTo(SupportTicket::class, 'support_ticket_id');
    }

    public function agent()
    {
        return $this->belongsTo(Agent::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function senderName(): string
    {
        if ($this->sender_type === self::SENDER_AGENT) {
            return $this->agent?->name ?? 'Agent';
        }

        return $this->user?->name ?? 'Admin';
    }
}
