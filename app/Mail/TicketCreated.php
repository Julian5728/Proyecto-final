<?php

namespace App\Mail;

use App\Models\Ticket;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TicketCreated extends Mailable
{
    use Queueable, SerializesModels;

    public $ticket;

    public function __Component__(Ticket $ticket)
    {
        $this->ticket = $ticket;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Confirmación de Ticket Técnico #' . $this->ticket->id,
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.ticket_created',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}