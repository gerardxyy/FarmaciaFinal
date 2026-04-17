<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PromoNotification extends Mailable
{
    use Queueable, SerializesModels;

    public User $usuario;
    public string $mensaje;

    public function __construct(User $usuario, string $mensaje)
    {
        $this->usuario  = $usuario;
        $this->mensaje  = $mensaje;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Aviso del sistema - MediCare Farmacia',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.promo-notification',
            with: [
                'usuario' => $this->usuario,
                'mensaje' => $this->mensaje,
                'fecha'   => now()->format('d/m/Y H:i'),
            ]
        );
    }
}
