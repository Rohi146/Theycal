<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class InquiryThankYouMail extends Mailable
{
    use Queueable, SerializesModels;

    public $inquiry;

    /**
     * Create a new message instance.
     */
    public function __construct($inquiry)
    {
        $this->inquiry = $inquiry;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Thank You for Your Enquiry')
                    ->view('emails.inquiry-thankyou') // 👈 Custom HTML Blade file
                    ->with(['inquiry' => $this->inquiry]);
    }
}
