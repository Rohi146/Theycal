<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AppointmentApproveMail extends Mailable
{
    use Queueable, SerializesModels;

    public $input;
    public $vcard;

    public function __construct($input, $vcard)
    {
        $this->input = $input;
        $this->vcard = $vcard;
    }

    public function build(): static
    {
        $subject = __('messages.mail.appointment_approve');

        return $this->subject($subject)
            ->view('emails.appointment_approve')
            ->with([
                'input' => $this->input,
                'vcard' => $this->vcard,
            ]);
    }
}
