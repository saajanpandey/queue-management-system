<?php

namespace App\Events;

use App\Models\Ticket;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TicketUpdateEvent
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public Ticket $ticket;

    /**
     * Create a new event instance.
     */
    public function __construct(Ticket $ticket)
    {
        $this->ticket = $ticket;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new Channel('tickets'),
        ];
    }
    public function broadcastAs(): string
    {
        return 'ticket.updated';
    }
    public function broadcastWith(): array
    {
        return [
            'id' => $this->ticket->id,
            'ticket_numer' => $this->ticket->ticket_number,
            'status' => $this->ticket->status,
            'created_at' => $this->ticket->created_at,
            'updated_at' => $this->ticket->updated_at,
        ];
    }
}
