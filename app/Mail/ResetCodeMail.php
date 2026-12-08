<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ResetCodeMail extends Mailable
{
    use Queueable, SerializesModels;

    public $code;
    public $name;

    /**
     * @param int $code El código de 6 dígitos
     * @param string $name El nombre del usuario
     */
    public function __construct($code, $name)
    {
        $this->code = $code;
        $this->name = $name;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Tu código de seguridad - Livenza App',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.reset_code',
            with: [
                'code' => $this->code,
                'name' => $this->name,
            ],
        );
    }
}