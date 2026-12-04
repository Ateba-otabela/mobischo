<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContactMessage extends Mailable
{
    use Queueable, SerializesModels;

    public $visitorName;
    public $visitorEmail;
    public $visitorSubject;
    public $visitorMessage;

    public function __construct(array $contact)
    {
        $this->visitorName = $contact['name'];
        $this->visitorEmail = $contact['email'];
        $this->visitorSubject = $contact['subject'] ?? null;
        $this->visitorMessage = $contact['message'];
    }

    public function build()
    {
        return $this->subject('Nouveau message via le formulaire Mobischo')
            ->view('emails.contact');
    }
}
