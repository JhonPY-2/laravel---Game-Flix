<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\Producto;

class PostCreateMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $userName,
        public string $productoNombre,
        public string $fechaInicio,
        public string $fechaFin,
        public int    $dias,
        public float  $total,
        public string $metodoPago,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '¡Tu alquiler ha sido confirmado!',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'email.post-created',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}