<?php

namespace App\Jobs;

use App\Models\Ticket;
use App\Mail\TicketCreated;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendTicketEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $ticket;

    public function __Component__(Ticket $ticket)
    {
        $this->ticket = $ticket;
    }

    public function handle(): void
    {
        Mail::to($this->ticket->user->email)->send(new TicketCreated($this->ticket));
    }
}