<?php

namespace App\Mail;

use App\Models\Contribution;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

// Confirmación para quien acaba de enviar su participación desde el sitio.
class AportacionRecibida extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Contribution $aportacion)
    {
    }

    public function envelope(): Envelope
    {
        $contacto = config('site.contacto_datos.correo');

        return new Envelope(
            subject: 'Recibimos tu participación',
            replyTo: $contacto ? [new Address($contacto)] : [],
        );
    }

    public function content(): Content
    {
        return new Content(markdown: 'emails.aportacion-recibida');
    }
}