<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class RevisorRequestMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;

    public $requestMessage;

    public function __construct(User $user, string $requestMessage)
    {
        $this->user = $user;
        $this->requestMessage = $requestMessage;
    }

    public function build()
    {
        return $this->subject('Nuova richiesta per diventare revisore')
            ->view('emails.revisor-request');
    }
}
