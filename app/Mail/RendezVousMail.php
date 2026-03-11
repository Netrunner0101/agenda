<?php

namespace App\Mail;

use App\Models\RendezVous;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class RendezVousMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public RendezVous $rendezVous,
        public string     $portalLink
    ) {}

    public function build()
    {
        return $this->subject('Votre rendez-vous — Pro Contact')
                    ->view('emails.rendez_vous');
    }
}
