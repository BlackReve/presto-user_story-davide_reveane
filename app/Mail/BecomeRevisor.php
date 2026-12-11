<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BecomeRevisor extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Le proprietà pubbliche sono disponibili nella vista della mail.
     *
     * @param  User  $user  l'utente che chiede di diventare revisore
     * @param  string  $motivation  perché vuole entrare nel team
     * @param  string  $link  link firmato per renderlo revisore
     */
    public function __construct(public User $user, public string $motivation, public string $link)
    {
        //
    }

    /**
     * Intestazione della mail: oggetto.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: __('ui.mail_request_subject', ['name' => $this->user->name]),
        );
    }

    /**
     * Vista con il contenuto della mail.
     */
    public function content(): Content
    {
        return new Content(
            view: 'mail.become-revisor',
        );
    }
}
