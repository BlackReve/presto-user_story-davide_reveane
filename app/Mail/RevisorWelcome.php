<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class RevisorWelcome extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param  User  $user  il nuovo revisore
     */
    public function __construct(public User $user)
    {
        //
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Benvenuto nel team dei revisori di Presto.it',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail.revisor-welcome',
        );
    }
}
