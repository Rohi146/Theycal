<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class UserRegistrationSuccessMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;

    public function __construct($user)
    {
        $this->user = $user;
    }

    public function build(): static
    {
        return $this->subject(__('messages.placeholder.user_registered_success'))
                    ->view('emails.user_registration_success')
                    ->with(['user' => $this->user]);
    }
}