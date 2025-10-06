<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class LandingContactUsMail extends Mailable
{
    use Queueable, SerializesModels;

    public $input;

    public function __construct($input)
    {
        $this->input = $input;
    }

    public function build(): static
    {
        $subject = __('messages.contact_us.enquiry');
        return $this->subject($subject)
            ->view('emails.landing_contact_us_mail')
            ->with(['input' => $this->input]);
    }
}